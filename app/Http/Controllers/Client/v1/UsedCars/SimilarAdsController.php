<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\QueryBuilder;

final class SimilarAdsController extends BaseController
{
    public function __invoke(Request $request, string $slugWithRef): JsonResponse
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:50',
            'page' => 'nullable|integer|min:1',
        ]);

        $perPage = (int) ($request->input('per_page', 12));

        $query = QueryBuilder::for(Post::class)
            ->with(['variant.vehicleModel', 'vehicleModel'])
            ->where('status', 'active')
            ->where('is_active', true);

        try {
            $currentPost = (clone $query)->where('slug', $slugWithRef)->first();
            if ( ! $currentPost) {
                if (preg_match('/AD-[A-Z0-9]+$/i', $slugWithRef, $matches)) {
                    $query->where('reference_id', $matches[0]);
                } elseif (preg_match('/-(\d+)$/', $slugWithRef, $matches)) {
                    $query->where('id', (int) $matches[1]);
                } else {
                    $query->where('slug', $slugWithRef);
                }

                $currentPost = $query->firstOrFail();
            }
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'This Ad is no longer available',
                'data' => null,
            ], 404);
        }

        $query = QueryBuilder::for(Post::class)
            ->with([
                'variant.vehicleModel.make',
                'vehicleModel.make',
                'featureMedia',
                'area.city',
                'registeredCity',
                'registeredProvince',
            ])
            ->where('id', '!=', $currentPost->id)
            ->where('status', 'active')
            ->where('is_active', true)
            ->whereNull('deleted_at');

        $user = Auth::user();

        if ($user) {
            $userPosts = QueryBuilder::for(Post::class)
                ->with([
                    'variant.vehicleModel.make',
                    'vehicleModel.make',
                    'featureMedia',
                    'area.city',
                    'registeredCity',
                    'registeredProvince',
                ])
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentPost->id)
                ->where('status', 'active')
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->where(function ($q): void {
                    $q->whereNull('post_expiry_date')
                        ->orWhere('post_expiry_date', '>=', now());
                })
                ->limit($perPage)
                ->get();

            if ($userPosts->count() >= $perPage) {
                $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
                    $userPosts,
                    $userPosts->count(),
                    $perPage,
                    $request->input('page', 1),
                    ['path' => $request->url(), 'query' => $request->query()],
                );

                return $this->formatResponse($paginated, 'user');
            }

            $remainingCount = $perPage - $userPosts->count();

            $query->where('user_id', '!=', $user->id);
        } else {
            $remainingCount = $perPage;
        }

        $makeId = null;
        $modelId = null;

        if ($currentPost->variant && $currentPost->variant->vehicleModel) {
            $makeId = $currentPost->variant->vehicleModel->make_id;
            $modelId = $currentPost->variant->vehicleModel->id;
        } elseif ($currentPost->vehicleModel) {
            $makeId = $currentPost->vehicleModel->make_id;
            $modelId = $currentPost->vehicleModel->id;
        }

        $query->where(function ($q) use ($makeId, $modelId, $currentPost): void {
            if ($makeId && $modelId) {
                $q->where(function ($subQ) use ($modelId): void {
                    $subQ->whereHas('variant.vehicleModel', function ($vq) use ($modelId): void {
                        $vq->where('id', $modelId);
                    })->orWhereHas('vehicleModel', function ($mq) use ($modelId): void {
                        $mq->where('id', $modelId);
                    });
                })
                    ->orWhere(function ($subQ) use ($makeId): void {
                        $subQ->whereHas('variant.vehicleModel.make', function ($vq) use ($makeId): void {
                            $vq->where('id', $makeId);
                        })->orWhereHas('vehicleModel.make', function ($mq) use ($makeId): void {
                            $mq->where('id', $makeId);
                        });
                    });
            }

            if ($currentPost->year) {
                $q->orWhereBetween('year', [
                    $currentPost->year - 2,
                    $currentPost->year + 2,
                ]);
            }
        });

        $query->orderByRaw("
            CASE 
                WHEN variant_id IN (SELECT id FROM variants WHERE model_id = ?) THEN 1
                WHEN model_id = ? THEN 2
                WHEN year BETWEEN ? AND ? THEN 3
                ELSE 4
            END
        ", [
            $modelId ?? 0,
            $modelId ?? 0,
            $currentPost->year - 2,
            $currentPost->year + 2,
        ]);

        $query->orderBy('ad_type', 'desc')
            ->orderBy('created_at', 'desc');

        $similarPosts = $query->paginate($remainingCount ?? $perPage)->appends($request->query());

        if ($user && isset($userPosts) && $userPosts->count() > 0) {
            $allPosts = $userPosts->concat($similarPosts->items());

            $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
                $allPosts,
                $userPosts->count() + $similarPosts->total(),
                $perPage,
                $request->input('page', 1),
                ['path' => $request->url(), 'query' => $request->query()],
            );

            return $this->formatResponse($paginated, 'mixed');
        }

        return $this->formatResponse($similarPosts, 'general');
    }

    private function formatResponse($paginator, string $type): JsonResponse
    {
        $data = $paginator->map(function ($post) {
            $variant = $post->variant;
            $model = $variant?->vehicleModel ?? $post->vehicleModel;
            $make = $model?->make;

            return [
                'id' => $post->id,
                'reference_id' => $post->reference_id,
                'slug' => $post->slug,
                'url' => "/used-cars/{$post->slug}-{$post->reference_id}",

                'title' => $post->name ?? trim(implode(' ', array_filter([
                    $make?->name,
                    $model?->name,
                    $variant?->name,
                    $post->year,
                ]))),

                'price' => (float) $post->price,
                'price_formatted' => 'PKR ' . number_format((float) $post->price),

                'year' => $post->year,
                'mileage' => $post->mileage,
                'mileage_formatted' => number_format($post->mileage) . ' km',

                'transmission' => ucfirst($post->transmission ?? 'N/A'),
                'fuel_type' => ucfirst($post->fuel_type ?? $post->engine_type ?? 'N/A'),
                'engine_capacity' => $post->engine_capacity,

                'make' => $make?->name,
                'model' => $model?->name,
                'variant' => $variant?->name,

                'location' => implode(', ', array_filter([
                    $post->area?->name,
                    $post->area?->city?->name,
                ])),

                'city' => $post->area?->city?->name,

                'registered_city' => $post->registeredCity?->name,
                'registered_province' => $post->registeredProvince?->name,

                'feature_media' => $post->featureMedia ? [
                    'url' => $post->featureMedia->path,
                    'name' => $post->featureMedia->name,
                ] : null,

                'ad_type' => $post->ad_type,
                'is_featured' => 'featured' === $post->ad_type,

                'posted_at' => $post->created_at?->diffForHumans(),
            ];
        });

        return response()->json([
            'data' => $data,
            'type' => $type,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'message' => 'Similar ads retrieved successfully',
        ]);
    }
}
