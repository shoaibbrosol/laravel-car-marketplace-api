<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Models\Conversation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;

final readonly class GetConversationsAction
{
    /**
     * Fetch paginated conversations for the authenticated user.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function handle(Request $request)
    {
        $user = Auth::user();

        $conversations = Conversation::with('conversationable')
            ->with([
                'post',
                'participantOne',
                'participantTwo',
                'messages' => function ($query) use ($request) {
                    $query->orderBy('id', 'desc')
                        ->take(1)
                        ->where('message', 'like', '%' . $request->get('search', '') . '%');
                }
            ])
            ->whereHas('participantOne') // participantOne must exist
            ->whereHas('participantTwo') // participantTwo must exist
            ->whereHas('post') // participantTwo must exist
            ->where(function ($query) use ($user) {
                $query->where('participant_one_id', $user->id)
                    ->orWhere('participant_two_id', $user->id);
            })
            ->orderBy('last_message_at', 'desc')
            ->get();

        return $conversations;
    }
}
