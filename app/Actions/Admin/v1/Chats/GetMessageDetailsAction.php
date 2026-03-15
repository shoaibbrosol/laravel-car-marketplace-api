<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Enums\Admin\v1\ChatEnums;
use App\Events\ConversationCreated;
use App\Http\Payloads\Admin\v1\Chats\GetOrCreateConversationPayload;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

final readonly class GetMessageDetailsAction
{
    /**
     * Get an existing conversation between two users, or create a new one.
     *
     * @return array
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle($id): Conversation
    {
        return Conversation::where('encrypted_id', $id)
        ->with(['messages', 'post', 'participantTwo.medias', 'participantOne.medias'])
        ->firstOrFail();
    }
}
