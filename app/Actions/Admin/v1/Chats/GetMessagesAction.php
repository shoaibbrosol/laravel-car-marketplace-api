<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

final readonly class GetMessagesAction
{
    /**
     * Fetch paginated messages for a conversation and mark unread messages as read.
     *
     * @param int $conversationId
     * @param int $perPage
     * @return LengthAwarePaginator
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle(string $conversationId)
    {
        $user = Auth::user();

        $conversation = Conversation::where('encrypted_id', $conversationId)
            ->whereHas('participantOne')
            ->whereHas('participantTwo')
            ->whereHas('post')
            ->with([
                'participantOne',
                'participantTwo',
                'post' => function ($q) {
                    $q->with(['medias']);
                }
            ])
            ->first();

        if (!$conversation) {
            throw ValidationException::withMessages([
                'failed' => ['Chat seems to be crashed or user has been removed.'],
            ]);
        }


        // Ensure user is part of the conversation
        if ($conversation->participant_one_id !== $user->id && $conversation->participant_two_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        // Fetch messages with relationships
        $messages = Message::where('conversation_id', $conversation->id)
            ->with(['sender', 'medias', 'conversation.participantOne', 'conversation.participantTwo'])
            ->whereHas('conversation.participantOne')
            ->whereHas('conversation.participantTwo')
            ->orderBy('created_at', 'desc')
            // ->paginate($perPage);
            ->get();

        // Mark unread messages as read
        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update([
                'read_at' => now(),
                'is_read' => true
            ]);

        return [
            'conversation' => $conversation,
            'messages' => $messages
        ];
    }
}
