<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\SendMessageAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

final class SendMessageController extends Controller
{
    public function __invoke(Request $request, SendMessageAction $action, string $conversationId): JsonResponse
    {
        $request->validate([
            'message' => 'required_without:attachments|string|max:5000',
            'attachments' => 'array|max:5',
            'attachments.*' => 'file|max:10240', // 10MB max
            'reply_to_message_id' => 'nullable|exists:messages,id'
        ]);

        $result = $action->handle(
            $conversationId,
            $request->input('message'),
            $request->file('attachments'),
            $request->input('reply_to_message_id')
        );

        return response()->json($result, $result['code'] ?? 200);
    }
}
