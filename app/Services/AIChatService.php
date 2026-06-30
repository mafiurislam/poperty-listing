<?php

namespace App\Services;

use App\Repositories\ChatRepositoryInterface;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AIChatService
{
    protected $chatRepo;
    protected $retrievalService;
    protected $openAIService;

    public function __construct(
        ChatRepositoryInterface $chatRepo,
        KnowledgeRetrievalService $retrievalService,
        OpenAIService $openAIService
    ) {
        $this->chatRepo = $chatRepo;
        $this->retrievalService = $retrievalService;
        $this->openAIService = $openAIService;
    }

    /**
     * Handle incoming user message, apply rate limits, retrieve DB RAG context, query LLM, and persist conversation logs.
     */
    public function handleChat(string $sessionId, ?int $userId, string $message, string $locale): array
    {
        // 1. Rate Limiting Protection (Max 10 messages per minute per session)
        $rateLimitKey = 'chatbot_rate_limit_' . md5($sessionId);
        $messageCount = Cache::get($rateLimitKey, 0);
        
        if ($messageCount >= 10) {
            return [
                'bot_message' => [
                    'message' => Setting::get('chatbot_fallback_message_' . $locale) ?: 'You are sending messages too quickly. Please wait a minute before replying.',
                    'created_at' => now()->format('H:i')
                ]
            ];
        }
        
        Cache::put($rateLimitKey, $messageCount + 1, now()->addMinute());

        // 2. Fetch or Create Conversation logs
        $conversation = $this->chatRepo->getOrCreateConversation($sessionId, $userId, $locale);

        // 3. Save User Message
        $userMsg = $this->chatRepo->saveMessage($conversation->id, 'user', trim($message));

        // 4. Retrieve context using knowledge index search
        $context = $this->retrievalService->retrieveContext($message);

        // 5. Load recent history transcript for context
        $history = $this->chatRepo->getRecentMessages($conversation->id, 8)->map(function ($msg) {
            return [
                'sender' => $msg->sender,
                'message' => $msg->message
            ];
        })->toArray();

        // 6. Request AI Response
        $loggingEnabled = Setting::get('chatbot_logging_enabled', '1') === '1';
        
        try {
            $botText = $this->openAIService->generateResponse($message, $context, $history);
        } catch (\Exception $e) {
            Log::error('RAG AI Chatbot Error: ' . $e->getMessage());
            $botText = Setting::get('chatbot_fallback_message_' . $locale) ?: 'I am experiencing connection issues. Please try again.';
        }

        // 7. Save Bot Message
        if ($loggingEnabled) {
            $this->chatRepo->saveMessage($conversation->id, 'bot', $botText);
        }
        
        $botCreatedAt = now()->format('H:i');

        return [
            'user_message' => [
                'message' => $userMsg->message,
                'created_at' => now()->format('H:i')
            ],
            'bot_message' => [
                'message' => $botText,
                'created_at' => $botCreatedAt
            ]
        ];
    }
}
