<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class GetUnreadMessagesCountController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $user = Auth::user();

        $unreadCount = Message::where('is_read', false)
            ->where(function ($query) use ($user) {
                $query
                    ->whereHas('conversation', function ($q) use ($user) {
                        $q->where('participant_one_id', $user->id)
                          ->orWhere('participant_two_id', $user->id);
                    })
                    ->where('sender_id', '!=', $user->id);
            })
            ->count();

        return response()->json([
            'status' => 'success',
            'count' => $unreadCount,
        ]);
    }
}
