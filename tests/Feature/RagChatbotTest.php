<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\SellerProfile;
use App\Models\Setting;
use App\Models\KnowledgeBase;
use App\Models\KnowledgeIndex;
use App\Jobs\ReindexKnowledgeBaseJob;
use App\Services\SearchService;
use App\Services\KnowledgeRetrievalService;
use App\Services\OpenAIService;
use App\Services\AIChatService;
use App\Repositories\ChatRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RagChatbotTest extends TestCase
{
    use RefreshDatabase;

    private $seller;
    private $property;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup base settings
        Setting::set('site_name', 'Test Bariwala');
        Setting::set('chatbot_enabled', '1');
        Setting::set('chatbot_api_key', 'test-api-key');
        Setting::set('chatbot_ai_provider', 'openai');
        Setting::set('chatbot_ai_model', 'gpt-4o-mini');

        // Create seller and category
        $user = User::create([
            'name' => 'John Seller',
            'email' => 'seller@test.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'phone' => '1234567890'
        ]);

        $sellerProfile = SellerProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Premium Properties Ltd',
            'email' => 'business@test.com',
            'phone' => '0987654321',
            'address' => 'Siliguri',
            'is_verified' => true
        ]);

        $category = Category::create([
            'name' => 'Flats',
            'slug' => 'flats',
            'type' => 'residential',
            'sort_order' => 1
        ]);

        // Create approved property
        $this->property = Property::create([
            'seller_profile_id' => $sellerProfile->id,
            'category_id' => $category->id,
            'title' => 'Luxurious 3 BHK Flat in Kolkata',
            'slug' => 'luxurious-3-bhk-flat-in-kolkata',
            'description' => 'Beautiful flat near Salt Lake Sector V hospital with lift and parking.',
            'price' => 5500000.00,
            'status' => 'approved',
            'listing_type' => 'sale',
            'area' => 1500,
            'area_unit' => 'sqft',
            'bedrooms' => 3,
            'bathrooms' => 3,
            'parking' => 1,
            'address' => 'Salt Lake Sector V',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'features' => ['lift', 'parking', 'gym']
        ]);
    }

    public function test_reindex_job_compiles_data(): void
    {
        // Add a Knowledge base FAQ document
        KnowledgeBase::create([
            'title' => 'Listing Verification',
            'content' => 'Property verification fee is ₹1000.'
        ]);

        // Dispatch Job synchronously
        ReindexKnowledgeBaseJob::dispatchSync();

        // Verify index entries exist in database
        $this->assertDatabaseHas('knowledge_indices', [
            'source_type' => 'property',
            'source_id' => $this->property->id,
            'title' => 'Property: Luxurious 3 BHK Flat in Kolkata'
        ]);

        $this->assertDatabaseHas('knowledge_indices', [
            'source_type' => 'knowledge_base',
            'title' => 'FAQ: Listing Verification'
        ]);

        $this->assertDatabaseHas('knowledge_indices', [
            'source_type' => 'cms',
            'title' => 'Company Profile, Contact Information and Office Timing'
        ]);
    }

    public function test_search_service_relevance_ranking(): void
    {
        ReindexKnowledgeBaseJob::dispatchSync();

        $searchService = app(SearchService::class);

        // Search by keyword in property features/location
        $results = $searchService->search('3 BHK Flat Kolkata');

        $this->assertGreaterThan(0, $results->count());
        $this->assertEquals('property', $results->first()->source_type);
        $this->assertStringContainsString('3 bhk', $results->first()->searchable_text);
    }

    public function test_search_service_caches_results(): void
    {
        ReindexKnowledgeBaseJob::dispatchSync();

        $searchService = app(SearchService::class);

        $query = 'Kolkata flats';
        $results1 = $searchService->search($query);

        // Modify searchable text directly in database to bypass live DB query
        KnowledgeIndex::where('source_type', 'property')->update([
            'searchable_text' => 'something entirely different'
        ]);

        // Search again, should hit cache and return the cached results
        $results2 = $searchService->search($query);
        $this->assertEquals($results1->count(), $results2->count());
    }

    public function test_ai_chat_service_rate_limiting(): void
    {
        $chatService = app(AIChatService::class);
        $sessionId = 'test-session-rate-limit';

        // Fake AI completions response
        Http::fake([
            'https://api.openai.com/v1/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Mocked OpenAI response.']]
                ]
            ], 200)
        ]);

        // Trigger 10 requests successfully
        for ($i = 0; $i < 10; $i++) {
            $response = $chatService->handleChat($sessionId, null, 'Hello', 'en');
            $this->assertArrayHasKey('bot_message', $response);
        }

        // Trigger 11th request, should be rate limited and return fallback message
        $response = $chatService->handleChat($sessionId, null, 'Hello', 'en');
        $this->assertStringContainsString('quickly', $response['bot_message']['message']);
    }

    public function test_chat_controller_sanitizes_input(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test-rag.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'phone' => '8888888888'
        ]);

        $this->actingAs($admin);

        Http::fake([
            'https://api.openai.com/v1/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Clean bot reply.']]
                ]
            ], 200)
        ]);

        // Send message containing HTML tags to verify stripping
        $response = $this->postJson(route('chatbot.message'), [
            'message' => '<b>Kolkata flats</b><script>alert("hack")</script>'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'user_message' => ['message', 'created_at'],
            'bot_message' => ['message', 'created_at']
        ]);
        
        // Assert input was stripped from b and script tags
        $this->assertEquals('Kolkata flatsalert("hack")', $response->json('user_message.message'));
    }

    public function test_admin_can_run_ai_diagnostic_test(): void
    {
        $admin = User::create([
            'name' => 'Admin Diagnostic',
            'email' => 'admin@test-diagnostic.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'phone' => '7777777777'
        ]);

        $this->actingAs($admin);

        Http::fake([
            'https://api.openai.com/v1/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Hello diagnostic back!']]
                ]
            ], 200)
        ]);

        $response = $this->post(route('admin.settings.chatbot.test'));
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_admin_can_run_gemini_diagnostic_test(): void
    {
        $admin = User::create([
            'name' => 'Admin Gemini Diagnostic',
            'email' => 'admin@test-gemini-diagnostic.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'phone' => '7777777776'
        ]);

        $this->actingAs($admin);

        Setting::set('chatbot_ai_provider', 'gemini');
        Setting::set('chatbot_ai_model', 'gemini-2.5-flash-lite');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Hello from Gemini!']
                            ],
                            'role' => 'model'
                        ],
                        'finishReason' => 'STOP',
                        'index' => 0
                    ]
                ]
            ], 200)
        ]);

        $response = $this->post(route('admin.settings.chatbot.test'));
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $response->assertSessionHas('success', 'AI Connection Test Successful! Response: Hello from Gemini!');
    }
}

