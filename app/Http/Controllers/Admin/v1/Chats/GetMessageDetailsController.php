<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\GetMessageDetailsAction;
use App\Actions\Admin\v1\Chats\GetOrCreateConversationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\v1\Chats\GetOrCreateConversationRequest;
use App\Http\Resources\Admin\v1\ChatConversationResource;
use Symfony\Component\HttpFoundation\JsonResponse;

final class GetMessageDetailsController extends Controller
{
    protected $action;
    public function __construct(GetMessageDetailsAction $action)
    {
        $this->action = $action;
    }
    public function __invoke(
        $id
    ): JsonResponse {
        $result = $this->action->handle($id);

        return response()->json(new ChatConversationResource($result));
    }
}
