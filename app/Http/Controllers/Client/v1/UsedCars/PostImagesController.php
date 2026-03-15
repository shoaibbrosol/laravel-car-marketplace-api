<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\QueryBuilder;

final class PostImagesController extends BaseController
{
    public function __invoke(Request $request, string $slugWithRef): JsonResponse
    {
        $request->validate([
            'include_inactive' => 'sometimes|boolean',
        ]);

        $base = QueryBuilder::for(Post::class)
            ->with(['featureMedia', 'medias'])
            ->whereNull('deleted_at');

        if ( ! $request->boolean('include_inactive')) {
            $base->where('status', 'active')->where('is_active', true);
        }

        try {
            $post = (clone $base)->where('slug', $slugWithRef)->first();
            if ( ! $post) {
                if (preg_match('/AD-[A-Z0-9]+$/i', $slugWithRef, $matches)) {
                    $base->where('reference_id', $matches[0]);
                } elseif (preg_match('/-(\d+)$/', $slugWithRef, $matches)) {
                    $base->where('id', (int) $matches[1]);
                } else {
                    $base->where('slug', $slugWithRef);
                }
                $post = $base->firstOrFail();
            }
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Ad not found',
                'data' => null,
            ], 404);
        }

        $images = [];

        if ($post->featureMedia) {
            $images[] = [
                'id' => $post->featureMedia->id,
                'url' => $post->featureMedia->path,
                'name' => $post->featureMedia->name,
                'is_feature' => true,
            ];
        }

        foreach ($post->medias as $media) {
            // Avoid duplicating featureMedia if it's part of medias
            if ($post->featureMedia && (int) $media->id === (int) $post->featureMedia->id) {
                continue;
            }
            $images[] = [
                'id' => $media->id,
                'url' => $media->path,
                'name' => $media->name,
                'is_feature' => false,
            ];
        }

        return response()->json([
            'data' => [
                'post_id' => $post->id,
                'reference_id' => $post->reference_id,
                'images' => $images,
                'count' => count($images),
            ],
        ]);
    }
}
