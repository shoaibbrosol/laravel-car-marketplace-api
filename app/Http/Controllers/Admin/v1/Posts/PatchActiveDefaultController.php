<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\JsonResponse;

final class PatchActiveDefaultController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {

        $validated = $request->validate([
            'post_ids' => ['required','array','min:1'],
            'post_ids.*' => ['integer','exists:posts,id'],
            'action' => ['required','in:active,in-active,default,not-default'],
        ]);

        $ids = $validated['post_ids'];
        $action = $validated['action'];

        $posts = Post::whereIn('id', $ids)->get();

        foreach ($posts as $post) {
            $logMethod = '';
            switch ($action) {
                case 'active':
                    $logMethod = 'post_activated';
                    $post->update(['is_active' => true]);
                    break;
                case 'in-active':
                    $logMethod = 'post_deactivated';
                    $post->update(['is_active' => false]);
                    break;
                case 'default':
                    $logMethod = 'post_default_set';
                    $post->update(['is_default' => true]);
                    break;
                case 'not-default':
                    $logMethod = 'post_default_unset';
                    $post->update(['is_default' => false]);
                    break;
            }

            activity()
                ->performedOn($post)
                ->causedBy(auth()->user())
                ->useLog('post_updated')
                ->withProperties(['method' => $logMethod, 'status' => 'success'])
                ->log(auth()->user()->name . ' has ' . ('post_activated' === $logMethod ? 'activated' : ('post_deactivated' === $logMethod ? 'deactivated' : ('post_default_set' === $logMethod ? 'set as default' : 'unset as default'))) . ' the post titled: "' . $post->title . '".');
        }

        return new JsonResponse([
            'message' => 'Posts updated successfully.',
            'data' => Post::whereIn('id', $ids)->get(),
        ]);
    }
}
