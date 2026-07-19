<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\SellerProfile;
use App\Models\Setting;
use App\Models\Translation;
use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use App\Models\KnowledgeBase;
use App\Jobs\ReindexKnowledgeBaseJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_sellers' => User::where('role', 'seller')->count(),
            'total_listings' => Property::count(),
            'pending_approval' => Property::where('status', 'payment_submitted')->count(),
            'approved_listings' => Property::where('status', 'approved')->count(),
            'total_views' => Property::sum('views_count'),
        ];

        // Fetch properties pending review (where payment proof has been submitted)
        $pendingProperties = Property::with(['category', 'sellerProfile.user'])
            ->where('status', 'payment_submitted')
            ->latest()
            ->get();

        // Fetch recent properties
        $recentProperties = Property::with(['category', 'sellerProfile.user'])
            ->latest()
            ->take(5)
            ->get();

        // Fetch current QR Code
        $qrCode = Setting::get('payment_qr_code');

        return view('admin.dashboard', compact('stats', 'pendingProperties', 'recentProperties', 'qrCode'));
    }

    public function showProperty(Property $property)
    {
        return view('admin.properties.show_pending', compact('property'));
    }

    public function verifyProperty(Request $request, Property $property)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_remarks' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $property->update([
            'status' => $request->status,
            'admin_remarks' => $request->status === 'rejected' ? $request->admin_remarks : null,
        ]);

        $statusText = $request->status === 'approved' ? 'approved & published' : 'rejected';

        return redirect()->route('admin.dashboard')->with('success', "Property '{$property->title}' has been successfully {$statusText}.");
    }

    public function settings()
    {
        $settings = Setting::pluck('value', 'key')->all();
        
        // Load translations grouped by key
        $dbTranslations = Translation::all();
        $translations = [];
        foreach ($dbTranslations as $trans) {
            $translations[$trans->key][$trans->locale] = $trans->value;
        }

        // Get list of unique translation keys
        $translationKeys = Translation::distinct()->pluck('key')->all();
        if (empty($translationKeys)) {
            // Safe fallback if not seeded
            $translationKeys = [
                'nav_home', 'nav_browse', 'nav_rentals', 'nav_buy', 'nav_dashboard', 'nav_logout',
                'nav_login', 'nav_register', 'hero_title', 'hero_subtitle', 'search_keyword_placeholder',
                'search_type_rent', 'search_type_buy', 'search_btn', 'featured_title', 'featured_subtitle',
                'latest_title', 'latest_subtitle', 'footer_text', 'contact_us', 'quick_links',
                'seller_program', 'how_it_works', 'register_as_seller', 'host_login', 'price', 'area',
                'bedrooms', 'bathrooms', 'parking', 'view_details', 'enquiry_title', 'enquiry_name',
                'enquiry_email', 'enquiry_phone', 'enquiry_message', 'enquiry_submit'
            ];
        }

        return view('admin.settings', compact('settings', 'translations', 'translationKeys'));
    }

    public function updateSettings(Request $request)
    {
        // Validate branding and image files
        $request->validate([
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'site_favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico|max:1024',
            'homepage_banner' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'payment_qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 1. Text & Config validations
        $fields = [
            'site_name', 'site_tagline', 'site_font', 'logo_width', 'logo_height',
            'company_name', 'contact_phone', 'whatsapp_number', 'contact_email', 'office_address',
            'header_bg_color', 'footer_bg_color', 'body_bg_color', 'primary_color', 'secondary_color',
            'button_color', 'button_hover_color', 'link_color', 'hover_color', 'card_bg_color',
            'border_color', 'text_color', 'footer_contact_title', 'working_hours', 'google_map_link',
            'footer_contact_enabled', 'footer_text_color', 'footer_link_color'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        // Handle banner removal
        if ($request->input('remove_homepage_banner') == '1') {
            $oldPath = Setting::get('homepage_banner');
            if ($oldPath && str_starts_with($oldPath, '/storage/')) {
                $relativePath = str_replace('/storage/', '', $oldPath);
                Storage::disk('public')->delete($relativePath);
            }
            Setting::set('homepage_banner', '');
        }

        // 2. File uploads handler
        $fileFields = ['site_logo', 'site_favicon', 'homepage_banner', 'footer_logo', 'payment_qr_code'];
        foreach ($fileFields as $fileField) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                $filename = $fileField . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                // Store in public disk under branding/
                $path = $file->storeAs('branding', $filename, 'public');
                Setting::set($fileField, '/storage/' . $path);
            }
        }

        return back()->with('success', 'Website settings updated successfully!');
    }

    public function updateTranslations(Request $request)
    {
        $request->validate([
            'translations' => 'required|array',
        ]);

        foreach ($request->input('translations', []) as $key => $values) {
            foreach ($values as $locale => $value) {
                Translation::updateOrCreate(
                    ['key' => $key, 'locale' => $locale],
                    ['value' => $value]
                );
            }
        }

        return back()->with('success', 'Website translations updated successfully!');
    }

    // Category CRUD
    public function categoriesIndex()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:residential,commercial,land,agricultural',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sort_order' => 'required|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'category_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            $imagePath = '/storage/' . $path;
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon ?? 'home',
            'image' => $imagePath,
            'sort_order' => $request->sort_order,
            'is_active' => true,
        ]);

        return back()->with('success', 'Category created successfully!');
    }

    public function categoriesUpdate(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:residential,commercial,land,agricultural',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        $imagePath = $category->image;

        if ($request->input('remove_image') == '1') {
            if ($imagePath && str_starts_with($imagePath, '/storage/')) {
                $relativePath = str_replace('/storage/', '', $imagePath);
                Storage::disk('public')->delete($relativePath);
            }
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($imagePath && str_starts_with($imagePath, '/storage/')) {
                $relativePath = str_replace('/storage/', '', $imagePath);
                Storage::disk('public')->delete($relativePath);
            }

            $file = $request->file('image');
            $filename = 'category_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            $imagePath = '/storage/' . $path;
        }

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon ?? 'home',
            'image' => $imagePath,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        return back()->with('success', 'Category updated successfully!');
    }

    public function categoriesDestroy(Category $category)
    {
        if ($category->properties()->count() > 0) {
            return back()->with('error', 'Cannot delete category as it has property listings assigned to it.');
        }

        $category->delete();
        return back()->with('success', 'Category deleted successfully!');
    }

    public function chatbotSettings()
    {
        $settings = Setting::pluck('value', 'key')->all();
        $knowledgeBase = KnowledgeBase::latest()->get();
        $conversations = ChatbotConversation::with(['user', 'messages'])
            ->withCount('messages')
            ->latest()
            ->get();

        return view('admin.chatbot', compact('settings', 'knowledgeBase', 'conversations'));
    }

    public function updateChatbotSettings(Request $request)
    {
        $request->validate([
            'chatbot_avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fields = [
            'chatbot_enabled', 'chatbot_name', 'chatbot_welcome_message_en', 'chatbot_welcome_message_bn',
            'chatbot_fallback_message_en', 'chatbot_fallback_message_bn', 'chatbot_suggested_questions',
            'chatbot_ai_provider', 'chatbot_api_key', 'chatbot_ai_model', 'chatbot_logging_enabled',
            'chatbot_temperature', 'chatbot_max_tokens', 'business_hours'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                if ($field === 'chatbot_api_key' && $request->input($field) === 'xxxxxxxxxxxxxxxx') {
                    continue;
                }
                Setting::set($field, $request->input($field));
            } else {
                // Handle checkbox toggles not sent in POST
                if (in_array($field, ['chatbot_enabled', 'chatbot_logging_enabled'])) {
                    Setting::set($field, '0');
                }
            }
        }

        if ($request->hasFile('chatbot_avatar')) {
            $file = $request->file('chatbot_avatar');
            $filename = 'chatbot_avatar_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('branding', $filename, 'public');
            Setting::set('chatbot_avatar', '/storage/' . $path);
        }

        return back()->with('success', 'Chatbot settings updated successfully!');
    }

    public function reindex()
    {
        ReindexKnowledgeBaseJob::dispatch();
        
        // Clear Search Cache to ensure fresh indices are queried
        cache()->flush();

        return back()->with('success', 'Knowledge base reindexing background job has been dispatched successfully! Your search cache was cleared.');
    }

    public function knowledgeBaseStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        KnowledgeBase::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return back()->with('success', 'Knowledge base document added successfully!');
    }

    public function knowledgeBaseDelete(KnowledgeBase $knowledge)
    {
        $knowledge->delete();
        return back()->with('success', 'Knowledge base document deleted successfully!');
    }

    public function exportChat(ChatbotConversation $conversation)
    {
        $conversation->load('messages');
        
        $fileName = 'chat_transcript_' . $conversation->id . '_' . date('Y-m-d') . '.txt';
        
        $headers = [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $content = "Chat Transcript - ID: {$conversation->id}\n";
        $content .= "Date: " . $conversation->created_at->toDayDateTimeString() . "\n";
        $content .= "User: " . ($conversation->user ? $conversation->user->name . " ({$conversation->user->email})" : 'Guest') . "\n";
        $content .= "--------------------------------------------------\n\n";

        foreach ($conversation->messages as $msg) {
            $sender = $msg->sender === 'user' ? 'USER' : 'BOT';
            $content .= "[{$msg->created_at->format('H:i:s')}] {$sender}: {$msg->message}\n\n";
        }

        return response($content, 200, $headers);
    }

    public function deleteChat(ChatbotConversation $conversation)
    {
        $conversation->delete();
        return back()->with('success', 'Chat conversation logs deleted successfully!');
    }

    public function testAIConnection()
    {
        $openAIService = app(\App\Services\OpenAIService::class);
        
        $response = $openAIService->generateResponse("Hello", "This is a diagnostic connection test. Respond with a short greeting message.");
        
        $fallback = Setting::get('chatbot_fallback_message_en') ?: 'I am sorry, but I am currently experiencing connection difficulties.';
        
        if ($response === $fallback) {
            return back()->with('error', 'AI Connection Test Failed! The API service returned the fallback response. Please verify your API keys, model names, and log files.');
        }
        
        return back()->with('success', 'AI Connection Test Successful! Response: ' . $response);
    }
}
