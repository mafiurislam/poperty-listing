<?php

namespace App\Http\Controllers;

use App\Repositories\ChatRepositoryInterface;
use App\Services\AIChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected $chatService;
    protected $chatRepo;

    public function __construct(
        AIChatService $chatService,
        ChatRepositoryInterface $chatRepo
    ) {
        $this->chatService = $chatService;
        $this->chatRepo = $chatRepo;
    }

    /**
     * Retrieve conversation history for current session.
     */
    public function history(Request $request)
    {
        $sessionId = $request->session()->getId();
        $conversation = $this->chatRepo->getConversationBySessionId($sessionId);

        if (!$conversation) {
            return response()->json([
                'messages' => []
            ]);
        }

        return response()->json([
            'messages' => $conversation->messages->map(function ($msg) {
                return [
                    'sender' => $msg->sender,
                    'message' => $msg->message,
                    'created_at' => $msg->created_at->format('H:i')
                ];
            })
        ]);
    }

    /**
     * Handle user message submission.
     */
    public function message(Request $request)
    {
        // CSRF verification is automatically handled by middleware.
        // Perform strict input validation.
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $message = strip_tags($request->input('message')); // Sanitize output / remove tags
        $sessionId = $request->session()->getId();
        $userId = Auth::id();
        $locale = app()->getLocale();

        $response = $this->chatService->handleChat($sessionId, $userId, $message, $locale);

        return response()->json($response);
    }
}
