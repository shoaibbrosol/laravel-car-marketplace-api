<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\HomeSearch;

use App\Events\Marketing\CarSearchStarted;
use App\Http\Requests\Client\HomeSearchRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Log;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class HomeSearchController extends BaseController
{
    public function __invoke(HomeSearchRequest $request): JsonResponse
    {
        //  Disable Telescope recording for this search request to improve performance
        if (class_exists('\Laravel\Telescope\Telescope')) {
            return \Laravel\Telescope\Telescope::withoutRecording(function () use ($request) {
                return $this->performSearch($request);
            });
        }
        
        return $this->performSearch($request);
    }
    
    private function performSearch(HomeSearchRequest $request): JsonResponse
    {
        $term = $request->getSearchTerm();
        $limit = max(100000, $request->getLimit() ?? 0);  // Minimum 100000

        Log::info('HomeSearch Request:', [
            'all_input' => $request->all(),
            'filter_search' => $request->input('filter.search'),
            'term' => $term,
            'limit' => $limit
        ]);

        if ('' === $term) {
            return response()->json([
                'data' => [
                    'makes' => [],
                    'models' => [],
                    'variants' => [],
                ],
            ]);
        }

        // Search in Post model using variant relationship to get make, model, and variant
        $term = trim((string) $term);

        // Dispatch marketing event when car search starts
        CarSearchStarted::dispatch($term);
        $like = '%' . $term . '%';
        
        // Try searching by post name first
        $posts = QueryBuilder::for(Post::class)
            ->select(['id', 'variant_id', 'model_id', 'name', 'description'])
            ->where('status', 'active')
            ->where('name', 'like', $like)
            ->with(['variant' => function ($query): void {
                $query->select(['id', 'name', 'slug', 'model_id']);
                $query->with(['vehicleModel' => function ($q): void {
                    $q->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                    $q->withTrashed();
                    $q->with(['make' => function ($m): void {
                        $m->select(['id', 'name', 'slug']);
                    }]);
                }]);
            }, 'vehicleModel' => function ($query): void {
                $query->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                $query->withTrashed();
                $query->with(['make' => function ($m): void {
                    $m->select(['id', 'name', 'slug']);
                }]);
            }])
            ->limit($limit)
            ->get();
        
        // If no results by post name, search by variant name
        if ($posts->isEmpty()) {
            $posts = QueryBuilder::for(Post::class)
                ->select(['id', 'variant_id', 'model_id', 'name', 'description'])
                ->where('status', 'active')
                ->whereHas('variant', function ($q) use ($like) {
                    $q->where('name', 'like', $like);
                })
                ->with(['variant' => function ($query): void {
                    $query->select(['id', 'name', 'slug', 'model_id']);
                    $query->with(['vehicleModel' => function ($q): void {
                        $q->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                        $q->withTrashed();
                        $q->with(['make' => function ($m): void {
                            $m->select(['id', 'name', 'slug']);
                        }]);
                    }]);
                }, 'vehicleModel' => function ($query): void {
                    $query->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                    $query->withTrashed();
                    $query->with(['make' => function ($m): void {
                        $m->select(['id', 'name', 'slug']);
                    }]);
                }])
                ->limit($limit)
                ->get();
        }
        
        // If no results by variant name, search by model name
        if ($posts->isEmpty()) {
            $posts = QueryBuilder::for(Post::class)
                ->select(['id', 'variant_id', 'model_id', 'name', 'description'])
                ->where('status', 'active')
                ->whereHas('variant.vehicleModel', function ($q) use ($like) {
                    $q->where('name', 'like', $like);
                })
                ->with(['variant' => function ($query): void {
                    $query->select(['id', 'name', 'slug', 'model_id']);
                    $query->with(['vehicleModel' => function ($q): void {
                        $q->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                        $q->withTrashed();
                        $q->with(['make' => function ($m): void {
                            $m->select(['id', 'name', 'slug']);
                        }]);
                    }]);
                }, 'vehicleModel' => function ($query): void {
                    $query->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                    $query->withTrashed();
                    $query->with(['make' => function ($m): void {
                        $m->select(['id', 'name', 'slug']);
                    }]);
                }])
                ->limit($limit)
                ->get();
        }
        
        // If no results by model name, search by make name
        if ($posts->isEmpty()) {
            $posts = QueryBuilder::for(Post::class)
                ->select(['id', 'variant_id', 'model_id', 'name', 'description'])
                ->where('status', 'active')
                ->whereHas('variant.vehicleModel.make', function ($q) use ($like) {
                    $q->where('name', 'like', $like);
                })
                ->with(['variant' => function ($query): void {
                    $query->select(['id', 'name', 'slug', 'model_id']);
                    $query->with(['vehicleModel' => function ($q): void {
                        $q->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                        $q->withTrashed();
                        $q->with(['make' => function ($m): void {
                            $m->select(['id', 'name', 'slug']);
                        }]);
                    }]);
                }, 'vehicleModel' => function ($query): void {
                    $query->select(['id', 'name', 'slug', 'make_id', 'deleted_at']);
                    $query->withTrashed();
                    $query->with(['make' => function ($m): void {
                        $m->select(['id', 'name', 'slug']);
                    }]);
                }])
                ->limit($limit)
                ->get();
        }

        Log::info('Posts found:', ['count' => $posts->count()]);

        // Extract and process unique makes, models, and variants from posts
        $allMakes = collect();
        $allModels = collect();
        $allVariants = collect();

        foreach ($posts as $post) {
            $variant = $post->variant;
            
            // Debug logging
           /*  Log::info('Processing post:', [
                'post_id' => $post->id,
                'variant_id' => $post->variant_id,
                'variant_loaded' => !is_null($variant),
                'variant_data' => $variant ? ['id' => $variant->id, 'name' => $variant->name, 'model_id' => $variant->model_id] : null,
                'variant_vehicle_model' => $variant ? $variant->vehicleModel : null,
            ]); */
            
            $vehicleModel = null;
            $make = null;

            // Get vehicleModel from variant or directly from post
            if ($variant && $variant->vehicleModel) {
                $vehicleModel = $variant->vehicleModel;
                $make = $vehicleModel->make ?? null;
            } elseif ($post->vehicleModel) {
                $vehicleModel = $post->vehicleModel;
                $make = $vehicleModel->make ?? null;
            }
            
            if (!$vehicleModel) {
                Log::warning('No vehicleModel found for post', ['post_id' => $post->id]);
                continue;
            }

            // Collect makes
            if ($make) {
                $allMakes->push([
                    'make_id' => (int) $make->id,
                    'make_name' => (string) $make->name,
                    'make_slug' => (string) $make->slug,
                    'title' => (string) $make->name,
                ]);
            }

            // Collect models
            $allModels->push([
                'model_id' => (int) $vehicleModel->id,
                'model_name' => (string) $vehicleModel->name,
                'model_slug' => (string) $vehicleModel->slug,
                'make_id' => $make ? (int) $make->id : null,
                'make_name' => $make?->name ?? null,
                'make_slug' => $make?->slug ?? null,
                'title' => trim(($make?->name ?? '') . ' ' . $vehicleModel->name),
            ]);

            // Collect variants (only if variant exists)
            if ($variant) {
                $allVariants->push([
                    'variant_id' => (int) $variant->id,
                    'variant_name' => (string) $variant->name,
                    'variant_slug' => (string) $variant->slug,
                    'model_id' => (int) $vehicleModel->id,
                    'model_name' => (string) $vehicleModel->name,
                    'model_slug' => (string) $vehicleModel->slug,
                    'make_id' => $make ? (int) $make->id : null,
                    'make_name' => $make?->name ?? null,
                    'make_slug' => $make?->slug ?? null,
                    'title' => trim($variant->name),
                    /* 'title' => trim(($make?->name ?? '') . ' ' . $vehicleModel->name . ' ' . $variant->name), */
                ]);
            }

        }

        // Get unique items
        $uniqueMakes = $allMakes->unique('make_id')->values();
        $uniqueModels = $allModels->unique('model_id')->values();
        $uniqueVariants = $allVariants->unique('variant_id')->values();

        Log::info('Final results:', [
            'makes' => $uniqueMakes->count(),
            'models' => $uniqueModels->count(),
            'variants' => $uniqueVariants->count(),
        ]);

       Log::info('All makes data:', ['data' => $uniqueMakes->toArray()]);

        return response()->json([
            'data' => [
                'makes' => $uniqueMakes,
                'models' => $uniqueModels,
                'variants' => $uniqueVariants,
            ],
        ]);
    }
}
