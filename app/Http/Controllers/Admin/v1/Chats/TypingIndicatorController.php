<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\SendTypingIndicatorAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

final class TypingIndicatorController extends Controller
{
    public function __invoke(Request $request, SendTypingIndicatorAction $action, int $conversationId): JsonResponse
    {
        $request->validate([
            'isTyping' => 'required|boolean'
        ]);

        $result = $action->handle($conversationId, $request->input('isTyping'));

        return response()->json($result, $result['code'] ?? 200);
    }
}
