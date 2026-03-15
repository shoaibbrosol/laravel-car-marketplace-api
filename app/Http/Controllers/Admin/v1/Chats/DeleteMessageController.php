<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\DeleteMessageAction;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\JsonResponse;

final class DeleteMessageController extends Controller
{
    public function __invoke(DeleteMessageAction $action, int $messageId): JsonResponse
    {
        $result = $action->handle($messageId);

        return response()->json($result, $result['code'] ?? 200);
    }
}
