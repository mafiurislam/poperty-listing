<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Setting;
use App\Models\KnowledgeBase;
use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    private $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create super admin
        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@banglarbariwala.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'phone' => '9999999999',
        ]);
        
        Setting::set('chatbot_enabled', '1');
        Setting::set('chatbot_api_key', 'test_key');
        Setting::set('chatbot_ai_provider', 'openai');
    }

    public function test_guest_can_access_chat_history(): void
    {
        $response = $this->get(route('chatbot.history'));
        $response->assertStatus(200);
        $response->assertJson(['messages' => []]);
    }

    public function test_admin_can_access_chatbot_settings_page(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.settings.chatbot'));
        $response->assertStatus(200);
        $response->assertSee('Chatbot Settings');
        $response->assertSee('Knowledge Base');
    }

    public function test_admin_can_update_chatbot_settings(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.settings.chatbot.update'), [
            'chatbot_enabled' => '1',
            'chatbot_name' => 'Support Bot 2',
            'chatbot_suggested_questions' => 'Hello, Help',
            'chatbot_welcome_message_en' => 'Welcome English',
            'chatbot_welcome_message_bn' => 'Welcome Bengali',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Support Bot 2', Setting::get('chatbot_name'));
        $this->assertEquals('Hello, Help', Setting::get('chatbot_suggested_questions'));
    }

    public function test_admin_can_crud_knowledge_base(): void
    {
        $this->actingAs($this->admin);

        // Store
        $response = $this->post(route('admin.settings.chatbot.knowledge-base.store'), [
            'title' => 'FAQ Refund',
            'content' => 'Refunds are processed in 5 days.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('knowledge_bases', [
            'title' => 'FAQ Refund',
            'content' => 'Refunds are processed in 5 days.',
        ]);

        $doc = KnowledgeBase::where('title', 'FAQ Refund')->first();
        $this->assertNotNull($doc);

        // Delete
        $deleteResponse = $this->delete(route('admin.settings.chatbot.knowledge-base.destroy', $doc->id));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('knowledge_bases', [
            'id' => $doc->id
        ]);
    }
}
