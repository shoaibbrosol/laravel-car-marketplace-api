<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Actions\Admin\v1\Posts\StoreOrUpdatePostAction;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class UpdateController extends BaseController
{
    public function __construct(private readonly StoreOrUpdatePostAction $action) {}

    public function __invoke(Request $request, Post $post)
    {
        // Delegate update to shared action to keep behavior identical to client
        $result = $this->action->handle(array_merge($request->all(), [
            'post_id' => $post->id,
        ]));

        return response()->json([
            'message' => 'Post updated',
            'data' => $result['post'],
        ]);
    }
}
