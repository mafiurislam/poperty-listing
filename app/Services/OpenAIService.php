<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    /**
     * Send structured conversation system prompt, context, and message history to OpenAI Chat Completions API.
     */
    public function generateResponse(string $message, string $context, array $history = []): string
    {
        $provider = Setting::get('chatbot_ai_provider', 'gemini');
        $apiKey = Setting::get('chatbot_api_key') ?: env('GEMINI_API_KEY') ?: env('OPENAI_API_KEY');
        
        $apiKey = trim($apiKey);

        if (empty($apiKey) || $apiKey === 'xxxxxxxxxxxxxxxx') {
            Log::warning('RAG AI Chatbot: API key is empty or placeholder.');
            return $this->getFallbackMessage();
        }

        $temperature = (float) Setting::get('chatbot_temperature', '0.7');
        $maxTokens = (int) Setting::get('chatbot_max_tokens', '500');
        $botName = Setting::get('chatbot_name', 'Bariwala AI');

        // Compile prompt rules
        $systemInstructions = "You are '{$botName}', the official real estate RAG chatbot assistant on the 'Banglar Bariwala' portal. You must answer customer questions politely and professionally.\n\n"
                            . "Retrieval-Augmented Generation Constraints:\n"
                            . "1. ALWAYS base your answers on the matching database search chunks provided in the CONTEXT below. Do NOT assume, guess, or invent details.\n"
                            . "2. Never invent property information. Never create fake prices, fake addresses, fake phone numbers, or fake seller details.\n"
                            . "3. If the user's question cannot be answered from the provided CONTEXT (e.g., they ask about a property that doesn't exist or is not in matching chunks), state politely that the information is currently not available, and suggest they contact customer support or click the Contact Us link.\n"
                            . "4. Automatic Language Detection: Automatically detect if the user is speaking English, Bengali/বাংলা, or Hindi/हिन्दी. Always respond in the EXACT same language (or mixed, like Benglish/Hinglish if they use it).\n"
                            . "5. Format properties as markdown links using the exact URLs from the match chunks, e.g. [Property Title](URL).\n"
                            . "6. Keep answers friendly, helpful, and concise.\n\n"
                            . "=== CONTEXT ===\n"
                            . "{$context}\n"
                            . "===============";

        if ($provider === 'openai') {
            return $this->callOpenAI($message, $systemInstructions, $history, $apiKey, $temperature, $maxTokens);
        } else {
            return $this->callGemini($message, $systemInstructions, $history, $apiKey, $temperature, $maxTokens);
        }
    }

    /**
     * OpenAI Chat Completion call.
     */
    protected function callOpenAI(string $message, string $systemInstructions, array $history, string $apiKey, float $temperature, int $maxTokens): string
    {
        $model = Setting::get('chatbot_ai_model', 'gpt-4o-mini');
        $url = 'https://api.openai.com/v1/chat/completions';

        $messages = [
            ['role' => 'system', 'content' => $systemInstructions]
        ];

        foreach ($history as $turn) {
            $messages[] = [
                'role' => $turn['sender'] === 'user' ? 'user' : 'assistant',
                'content' => $turn['message']
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $message
        ];

        try {
            Log::info("RAG AI Chatbot OpenAI Request:", [
                'url' => $url,
                'model' => $model,
                'messages' => $messages,
                'temperature' => $temperature,
                'maxTokens' => $maxTokens
            ]);

            $response = Http::withoutVerifying()->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json'
            ])->post($url, [
                'model' => $model,
                'messages' => $messages,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens
            ]);

            Log::info("RAG AI Chatbot OpenAI Response Status: " . $response->status());

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['choices'][0]['message']['content'] ?? null;
                if ($text !== null) {
                    Log::info("RAG AI Chatbot OpenAI Response Text successfully parsed.");
                    return $text;
                }
                
                Log::warning("RAG AI Chatbot OpenAI Response format unexpected:", ['response' => $data]);
            } else {
                Log::error("RAG AI Chatbot OpenAI Failed response error:", [
                    'status' => $response->status(),
                    'error_message' => $response->reason(),
                    'request_body' => [
                        'model' => $model,
                        'messages' => $messages,
                    ],
                    'response_body' => $response->json() ?? $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error("RAG AI Chatbot OpenAI Exception occurred:", [
                'error' => $e->getMessage(),
                'status' => 500,
                'stack_trace' => $e->getTraceAsString(),
                'request_body' => [
                    'model' => $model,
                    'messages' => $messages,
                ]
            ]);
        }

        return $this->getFallbackMessage();
    }

    /**
     * Google Gemini API call.
     */
    protected function callGemini(string $message, string $systemInstructions, array $history, string $apiKey, float $temperature, int $maxTokens): string
    {
        $model = Setting::get('chatbot_ai_model', 'gemini-2.5-flash');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        // Format and alternate roles strictly for Gemini to prevent 400 Bad Request
        $contents = [];
        foreach ($history as $turn) {
            $contents[] = [
                'role' => $turn['sender'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $turn['message']]]
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        // Ensure roles alternate and first message is user
        $sanitizedContents = $this->sanitizeGeminiContents($contents);

        try {
            $maskedUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=MASKED_KEY";
            Log::info("RAG AI Chatbot Gemini Request:", [
                'url' => $maskedUrl,
                'model' => $model,
                'contents' => $sanitizedContents,
                'temperature' => $temperature,
                'maxTokens' => $maxTokens
            ]);

            $response = Http::withoutVerifying()->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    'contents' => $sanitizedContents,
                    'systemInstruction' => [
                        'parts' => [['text' => $systemInstructions]]
                    ],
                    'generationConfig' => [
                        'temperature' => $temperature,
                        'maxOutputTokens' => $maxTokens
                    ]
                ]);

            Log::info("RAG AI Chatbot Gemini Response Status: " . $response->status());

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($text !== null) {
                    Log::info("RAG AI Chatbot Gemini Response Text successfully parsed.");
                    return $text;
                }
                
                Log::warning("RAG AI Chatbot Gemini Response format unexpected:", ['response' => $data]);
            } else {
                Log::error("RAG AI Chatbot Gemini Failed response error:", [
                    'status' => $response->status(),
                    'error_message' => $response->reason(),
                    'request_body' => [
                        'model' => $model,
                        'contents' => $sanitizedContents,
                    ],
                    'response_body' => $response->json() ?? $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error("RAG AI Chatbot Gemini Exception occurred:", [
                'error' => $e->getMessage(),
                'status' => 500,
                'stack_trace' => $e->getTraceAsString(),
                'request_body' => [
                    'model' => $model,
                    'contents' => $sanitizedContents,
                ]
            ]);
        }

        return $this->getFallbackMessage();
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

    /**
     * Fallback message.
     */
    protected function getFallbackMessage(): string
    {
        return Setting::get('chatbot_fallback_message_en', 'I am sorry, but I am currently experiencing connection difficulties.');
    }
}
