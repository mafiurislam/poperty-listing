<?php

namespace App\Services;

use App\Models\Property;
use App\Models\Setting;
use App\Models\KnowledgeBase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Get response from the AI assistant.
     */
    public function getResponse(string $message, array $history = []): string
    {
        $enabled = Setting::get('chatbot_enabled', '1');
        if ($enabled !== '1') {
            return Setting::get('chatbot_fallback_message_en', 'I am currently offline. Please try again later.');
        }

        // 1. Fetch RAG Context
        $context = $this->buildContext($message);

        // 2. Format History
        $formattedHistory = [];
        foreach ($history as $chat) {
            $formattedHistory[] = [
                'role' => $chat['sender'] === 'user' ? 'user' : 'assistant',
                'content' => $chat['message']
            ];
        }

        // 3. Select Provider
        $provider = Setting::get('chatbot_ai_provider', 'gemini');
        $apiKey = Setting::get('chatbot_api_key') ?: env('GEMINI_API_KEY') ?: env('OPENAI_API_KEY');
        
        $apiKey = trim($apiKey);
        
        if (empty($apiKey) || $apiKey === 'xxxxxxxxxxxxxxxx') {
            Log::warning('AI Chatbot: API key is not configured or placeholder.');
            return Setting::get('chatbot_fallback_message_en', 'I am sorry, but my AI system is currently unconfigured. Please contact support.');
        }

        if ($provider === 'openai') {
            return $this->callOpenAI($message, $context, $formattedHistory, $apiKey);
        } else {
            return $this->callGemini($message, $context, $formattedHistory, $apiKey);
        }
    }

    /**
     * Build RAG context from DB settings, properties, FAQs, and custom knowledge documents.
     */
    protected function buildContext(string $message): string
    {
        // Retrieve dynamic site info
        $siteName = Setting::get('site_name', 'Banglar Bariwala');
        $siteTagline = Setting::get('site_tagline', 'Bengal\'s Premium Property Portal');
        $phone = Setting::get('contact_phone', '+91 (33) 4001-5002');
        $whatsapp = Setting::get('whatsapp_number', '+919876543210');
        $email = Setting::get('contact_email', 'support@banglarbariwala.com');
        $address = Setting::get('office_address', 'Salt Lake Sector V, Kolkata, India');
        
        $context = "Website Branding & Information:\n";
        $context .= "- Website Name: {$siteName}\n";
        $context .= "- Tagline: {$siteTagline}\n";
        $context .= "- Phone Contact: {$phone}\n";
        $context .= "- WhatsApp Number: {$whatsapp}\n";
        $context .= "- Support Email: {$email}\n";
        $context .= "- Office Address: {$address}\n\n";

        // Query custom knowledge bases (FAQs / trained text)
        $knowledge = KnowledgeBase::all();
        if ($knowledge->count() > 0) {
            $context .= "Custom Knowledge Base & FAQs:\n";
            foreach ($knowledge as $doc) {
                $context .= "- Topic: {$doc->title}\n  Details: {$doc->content}\n";
            }
            $context .= "\n";
        }

        // Search properties dynamically based on query parsing
        $properties = $this->searchProperties($message);
        if ($properties->count() > 0) {
            $context .= "Matching Properties Found in Database:\n";
            foreach ($properties as $prop) {
                $link = route('properties.show', $prop->slug);
                $context .= "- [{$prop->title}] - Price: {$prop->formatted_price}, Location: {$prop->city}, Bedrooms: {$prop->bedrooms}, Type: For {$prop->listing_type}, Link: {$link}\n";
            }
            $context .= "\n";
        }

        return $context;
    }

    /**
     * Parse the natural language query and search SQLite properties.
     */
    protected function searchProperties(string $message): \Illuminate\Support\Collection
    {
        $messageLower = strtolower($message);
        $query = Property::with(['category'])->where('status', 'approved');

        // Extract bedrooms (e.g. 2 BHK, 2 BHKs, 2 bedroom)
        if (preg_match('/(\d+)\s*(?:bhk|bedroom)/i', $message, $matches)) {
            $query->where('bedrooms', $matches[1]);
        }

        // Extract listing type
        if (str_contains($messageLower, 'rent') || str_contains($messageLower, 'ভাড়া')) {
            $query->where('listing_type', 'rent');
        } elseif (str_contains($messageLower, 'buy') || str_contains($messageLower, 'sale') || str_contains($messageLower, 'ক্রয়') || str_contains($messageLower, 'বিক্রয়')) {
            $query->where('listing_type', 'sale');
        }

        // Extract Price Limits (Lakhs, Crores, Lakh, Cr)
        if (preg_match('/under\s*(?:rs\.?)?\s*(\d+)\s*(?:lakh|lakhs|লাখ)/i', $message, $matches)) {
            $price = $matches[1] * 100000;
            $query->where('price', '<=', $price);
        } elseif (preg_match('/under\s*(?:rs\.?)?\s*(\d+)\s*(?:cr|crore|ক্রোর)/i', $message, $matches)) {
            $price = $matches[1] * 10000000;
            $query->where('price', '<=', $price);
        }

        // Extract known cities (Kolkata, Siliguri, Durgapur)
        $cities = ['kolkata', 'siliguri', 'durgapur', 'howrah'];
        foreach ($cities as $city) {
            if (str_contains($messageLower, $city)) {
                $query->where('city', 'like', '%' . $city . '%');
            }
        }

        // Apply general keyword search if no matching fields above
        if (!str_contains($messageLower, 'bhk') && !str_contains($messageLower, 'under') && $properties = Property::where('status', 'approved')->count()) {
            $words = explode(' ', $messageLower);
            $query->where(function($q) use ($words) {
                foreach ($words as $word) {
                    if (strlen($word) > 2) {
                        $q->orWhere('title', 'like', '%' . $word . '%')
                          ->orWhere('description', 'like', '%' . $word . '%')
                          ->orWhere('city', 'like', '%' . $word . '%')
                          ->orWhere('address', 'like', '%' . $word . '%');
                    }
                }
            });
        }

        return $query->latest()->take(5)->get();
    }

    /**
     * Call Gemini API.
     */
    protected function callGemini(string $message, string $context, array $history, string $apiKey): string
    {
        $model = Setting::get('chatbot_ai_model', 'gemini-2.5-flash');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $systemInstruction = $this->getSystemInstructions($context);

        // Map history to Gemini format (user -> user, model -> assistant)
        $contents = [];
        foreach ($history as $turn) {
            $contents[] = [
                'role' => $turn['role'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $turn['content']]]
            ];
        }
        
        // Add current user prompt
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        $sanitizedContents = $this->sanitizeGeminiContents($contents);

        try {
            $response = Http::withoutVerifying()->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    'contents' => $sanitizedContents,
                    'systemInstruction' => [
                        'parts' => [['text' => $systemInstruction]]
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? $this->getFallbackMessage();
            }

            Log::error('AI Chatbot Gemini Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('AI Chatbot Gemini Exception: ' . $e->getMessage());
        }

        return $this->getFallbackMessage();
    }

    /**
     * Call OpenAI API.
     */
    protected function callOpenAI(string $message, string $context, array $history, string $apiKey): string
    {
        $model = Setting::get('chatbot_ai_model', 'gpt-4o-mini');
        $url = "https://api.openai.com/v1/chat/completions";

        $systemInstruction = $this->getSystemInstructions($context);

        $messages = [
            ['role' => 'system', 'content' => $systemInstruction]
        ];

        foreach ($history as $turn) {
            $messages[] = [
                'role' => $turn['role'],
                'content' => $turn['content']
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $message
        ];

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json'
            ])->post($url, [
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.7
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['choices'][0]['message']['content'] ?? $this->getFallbackMessage();
            }

            Log::error('AI Chatbot OpenAI Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('AI Chatbot OpenAI Exception: ' . $e->getMessage());
        }

        return $this->getFallbackMessage();
    }

    /**
     * Get core prompt constraints.
     */
    protected function getSystemInstructions(string $context): string
    {
        $botName = Setting::get('chatbot_name', 'Bariwala AI');
        $welcome = Setting::get('chatbot_welcome_message_en', 'Hello! How can I assist you with Bengal properties today?');
        
        return "You are an intelligent real estate virtual assistant named '{$botName}' on the 'Banglar Bariwala' portal. You must be polite, concise, and professional.\n\n" .
               "Constraints:\n" .
               "1. You MUST detect the customer's language (supports English, Bengali/বাংলা, and Hindi/हिन्दी) and respond in the same language. For example, if they speak Bengali, respond in Bengali. If mixed, use mixed/Benglish.\n" .
               "2. Use the following context as your ONLY source of truth: \n=== CONTEXT ===\n{$context}===============\n\n" .
               "3. If the user asks about properties matching their search, recommend the ones from the 'Matching Properties Found in Database' list in the context. Output their titles, prices, and the exact provided links clearly so they can click them. Use markdown formatting for links: [Property Title](link).\n" .
               "4. If you cannot find the answer to the user's question in the provided context (e.g. details are missing), inform them politely that you do not have that information and guide them to contact support using the contact info (email/phone/address/WhatsApp link) provided in the context.\n" .
               "5. NEVER make up or invent information (no hallucination). If it is not in the context, say you don't know and offer support channels.\n" .
               "6. Keep replies concise, friendly, and structured.";
    }

    /**
     * Get fallback message.
     */
    protected function getFallbackMessage(): string
    {
        return Setting::get('chatbot_fallback_message_en', 'I am sorry, but I am having trouble connecting to my AI service. Please contact customer support directly.');
    }

    /**
     * Sanitize Gemini contents to alternate role strictly (user -> model) and start with user.
     */
    protected function sanitizeGeminiContents(array $contents): array
    {
        $sanitized = [];
        $lastRole = null;

        foreach ($contents as $turn) {
            $role = $turn['role'];
            if ($role === $lastRole) {
                // Merge consecutive message parts of the same role
                if (!empty($sanitized)) {
                    $lastIndex = count($sanitized) - 1;
                    $sanitized[$lastIndex]['parts'][0]['text'] .= "\n" . $turn['parts'][0]['text'];
                }
            } else {
                $sanitized[] = $turn;
                $lastRole = $role;
            }
        }

        // Ensure the first message starts with 'user' role
        while (!empty($sanitized) && $sanitized[0]['role'] !== 'user') {
            array_shift($sanitized);
        }

        return $sanitized;
    }
}
