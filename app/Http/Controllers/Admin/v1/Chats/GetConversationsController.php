<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\GetConversationsAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Chat\ChatCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class GetConversationsController extends Controller
{
    public function __invoke(Request $request,GetConversationsAction $action): JsonResponse
    {
        $conversations = $action->handle($request);
        
        return response()->json(new ChatCollection($conversations));
    }
}
