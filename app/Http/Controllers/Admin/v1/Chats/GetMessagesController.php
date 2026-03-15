<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\GetMessagesAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Chat\MessageResource;
use App\Http\Resources\Client\v1\UsedCars\PostResource;
use Symfony\Component\HttpFoundation\JsonResponse;

final class GetMessagesController extends Controller
{
    public function __invoke(GetMessagesAction $action, string $conversationId): JsonResponse
    {
        $messages = $action->handle($conversationId);

        $return = [
            'post' => new PostResource($messages['conversation']->post),
            'messages' => new MessageResource($messages['messages']),
        ];

        return response()->json($return);
    }
}
