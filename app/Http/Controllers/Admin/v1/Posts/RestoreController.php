<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\JsonResponse;

final class RestoreController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'post_ids' => ['required','array','min:1'],
            'post_ids.*' => ['integer','exists:posts,id'],
        ]);

        $ids = $validated['post_ids'];

        DB::transaction(function () use ($ids): void {
            $posts = Post::withTrashed()->whereIn('id', $ids)->get();
            foreach ($posts as $post) {
                if ($post->trashed()) {
                    $post->restore();

                    activity()
                        ->performedOn($post)
                        ->causedBy(auth()->user())
                        ->useLog('post_restored')
                        ->withProperties(['method' => 'post_restored', 'status' => 'success'])
                        ->log(auth()->user()->name . ' has restored the post titled: ' . $post->title);
                        
                }
            }
        });

        $restored = Post::whereIn('id', $ids)->get();

        return new JsonResponse([
            'message' => 'Posts restored successfully.',
            'data' => $restored,
        ]);
    }
}
