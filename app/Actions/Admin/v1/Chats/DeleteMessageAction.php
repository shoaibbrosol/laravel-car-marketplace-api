<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Events\MessageDeleted;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

final readonly class DeleteMessageAction
{
    /**
     * Delete a message if the authenticated user is the sender.
     *
     * @param int $messageId
     * @return array
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle(int $messageId): array
    {
        $user = Auth::user();

        $message = Message::with('conversation')->findOrFail($messageId);

        // Ensure user is the sender
        if ($message->sender_id !== $user->id) {
            return [
                'status' => 'error',
                'message' => 'Unauthorized',
                'code' => 403
            ];
        }

        $conversationId = $message->conversation_id;

        // Broadcast deletion before actually deleting
        broadcast(new MessageDeleted($messageId, $conversationId, $user->id))->toOthers();

        // Soft delete the message
        $message->delete();

        return [
            'status' => 'success',
            'message' => 'Message deleted successfully'
        ];
    }
}
