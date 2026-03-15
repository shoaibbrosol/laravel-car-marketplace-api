<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Events\TypingIndicator;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;

final readonly class SendTypingIndicatorAction
{
    /**
     * Broadcast a typing indicator for a conversation.
     *
     * @param int $conversationId
     * @param bool $isTyping
     * @return array
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle(int $conversationId, bool $isTyping): array
    {
        $user = Auth::user();
        $conversation = Conversation::findOrFail($conversationId);

        // Ensure user is part of the conversation
        if ($conversation->participant_one_id !== $user->id && $conversation->participant_two_id !== $user->id) {
            return [
                'status' => 'error',
                'message' => 'Unauthorized',
                'code' => 403
            ];
        }

        // Broadcast typing indicator
        broadcast(new TypingIndicator($user->id, $user->name, $conversationId, $isTyping))->toOthers();

        return [
            'status' => 'success',
            'message' => 'Typing indicator sent'
        ];
    }
}
