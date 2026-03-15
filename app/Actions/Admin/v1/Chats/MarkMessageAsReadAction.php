<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Events\MessageRead;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

final readonly class MarkMessageAsReadAction
{
    /**
     * Mark a message as read if the authenticated user is part of the conversation
     * and is not the sender.
     *
     * @param int $messageId
     * @return array
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle(int $messageId): array
    {
        $user = Auth::user();
        $message = Message::with('conversation')->findOrFail($messageId);

        $conversation = $message->conversation;

        // Ensure user is part of the conversation
        if ($conversation->participant_one_id !== $user->id && $conversation->participant_two_id !== $user->id) {
            return [
                'status' => 'error',
                'message' => 'Unauthorized',
                'code' => 403
            ];
        }

        // Only mark as read if user is not the sender
        if ($message->sender_id !== $user->id && !$message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            // Broadcast read receipt
            broadcast(new MessageRead($message, $user->id))->toOthers();
        }

        return [
            'status' => 'success',
            'message' => 'Message marked as read'
        ];
    }
}
