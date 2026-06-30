<?php

namespace App\Repositories;

use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use Illuminate\Support\Collection;

class ChatRepository implements ChatRepositoryInterface
{
    public function getConversationBySessionId(string $sessionId): ?ChatbotConversation
    {
        return ChatbotConversation::with('messages')
            ->where('session_id', $sessionId)
            ->first();
    }

    public function getOrCreateConversation(string $sessionId, ?int $userId, string $locale): ChatbotConversation
    {
        return ChatbotConversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'user_id' => $userId,
                'locale' => $locale
            ]
        );
    }

    public function saveMessage(string $conversationId, string $sender, string $message): ChatbotMessage
    {
        return ChatbotMessage::create([
            'conversation_id' => $conversationId,
            'sender' => $sender,
            'message' => $message
        ]);
    }

    public function getRecentMessages(string $conversationId, int $limit = 10): Collection
    {
        return ChatbotMessage::where('conversation_id', $conversationId)
            ->orderBy('id', 'desc')
            ->take($limit)
            ->get()
            ->reverse()
            ->values();
    }
}
