<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Enums\Admin\v1\ChatEnums;
use App\Events\ConversationCreated;
use App\Http\Payloads\Admin\v1\Chats\GetOrCreateConversationPayload;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

final readonly class GetOrCreateConversationAction
{
    /**
     * Get an existing conversation between two users, or create a new one.
     *
     * @return array
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle(GetOrCreateConversationPayload $payload): array
    {
        $currentUser = Auth::user();
        $otherUser = User::findOrFail($payload->user_id);

        if ($currentUser->id === $otherUser->id) {
            return [
                'status' => 'error',
                'message' => 'Cannot start conversation with yourself',
                'code' => 400
            ];
        }

        $currentUserId = $currentUser->id;
        $otherUserId = $otherUser->id;

        // Check if a conversation already exists using scope
        $conversation = Conversation::betweenUsers($currentUserId, $otherUserId, $payload->type_id, $payload->type)->first();

        $model = ChatEnums::models[$payload->type]['model'];
        // If not, create a new conversation
        if (!$conversation) {
            $conversation = Conversation::updateOrCreate([
                'participant_one_id' => $currentUserId,
                'participant_two_id' => $otherUserId,
                'conversationable_id' => $payload->type_id,
                'conversationable_type' => $model,
            ], [
                'participant_one_id' => $currentUserId,
                'participant_two_id' => $otherUserId,
                'encrypted_id' => bin2hex(random_bytes(16)),
                'conversationable_id' => $payload->type_id,
                'conversationable_type' => $model,
            ]);

            // Broadcast to both users
            broadcast(new ConversationCreated($conversation, $currentUserId));
            broadcast(new ConversationCreated($conversation, $otherUserId));
        }

        $conversation->load(['participantOne', 'participantTwo']);

        return [
            'status' => 'success',
            'data' => [
                'conversation' => $conversation,
                'other_user' => $otherUser
            ]
        ];
    }
}
