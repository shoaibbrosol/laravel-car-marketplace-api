<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\GetOrCreateConversationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\v1\Chats\GetOrCreateConversationRequest;
use Symfony\Component\HttpFoundation\JsonResponse;

final class GetOrCreateConversationController extends Controller
{
    protected $action;
    public function __construct(GetOrCreateConversationAction $action)
    {
        $this->action = $action;
    }
    public function __invoke(
        GetOrCreateConversationRequest $request,
    ): JsonResponse {
        $payload = $request->toPayload();

        $result = $this->action->handle($payload);

        return response()->json($result, $result['code'] ?? 200);
    }
}
