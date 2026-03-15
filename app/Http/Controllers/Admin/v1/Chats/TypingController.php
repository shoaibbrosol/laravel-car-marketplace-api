<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Events\UserTyping;
use Illuminate\Http\Request;

final readonly class TypingController
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|string',
        ]);

        event(new UserTyping(
            $request->conversation_id,
            auth()->id()
        ));

        return response()->json([
            'success' => true,
            'message' => 'User is typing',
            'user_id' => auth()->id(),
            'conversation_id' => $request->conversation_id,
        ]);
    }
}
