<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class AdsDeleteController extends BaseController
{
    public function __invoke(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $post = Post::query()
            ->where('id', (int) $id)
            ->where('user_id', $user->id)
            ->first();

        if (! $post) {
            return response()->json([
                'message' => 'Ad not found or not owned by the user.',
            ], 404);
        }

        $post->delete();

        return response()->json([
            'message' => 'Ad deleted successfully.',
            'data' => [
                'id' => (int) $id,
                'deleted' => true,
            ],
        ]);
    }
}
