<?php

namespace App\Repositories;

use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use Illuminate\Support\Collection;

interface ChatRepositoryInterface
{
    /**
     * Retrieve conversation details by session identifier.
     */
    public function getConversationBySessionId(string $sessionId): ?ChatbotConversation;

    /**
     * Retrieve existing conversation or create a new one.
     */
    public function getOrCreateConversation(string $sessionId, ?int $userId, string $locale): ChatbotConversation;

    /**
     * Persist a message to the conversation timeline.
     */
    public function saveMessage(string $conversationId, string $sender, string $message): ChatbotMessage;

    /**
     * Fetch recent message history context.
     */
    public function getRecentMessages(string $conversationId, int $limit = 10): Collection;
}
