<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\MarkMessageAsReadAction;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\JsonResponse;

final class MarkAsReadController extends Controller
{
    public function __invoke(MarkMessageAsReadAction $action, int $messageId): JsonResponse
    {
        $result = $action->handle($messageId);

        return response()->json($result, $result['code'] ?? 200);
    }
}
