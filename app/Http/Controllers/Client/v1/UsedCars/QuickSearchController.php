<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\Make;
use App\Models\Variant;
use App\Models\VehicleModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class QuickSearchController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'filter.search' => ['nullable', 'string'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $term = trim((string) ($request->input('filter.search') ?? ''));
        $limit = (int) ($request->integer('limit') ?: 10);

        // If empty search term, return empty lists
        if ('' === $term) {
            return response()->json([
                'data' => [
                    'makes' => [],
                    'models' => [],
                    'variant' => [],
                ],
            ]);
        }

        $makes = QueryBuilder::for(Make::class)
            ->select(['id', 'name', 'slug'])
            ->where('is_active', true)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($q, $value): void {
                    if (null === $value || '' === trim((string) $value)) {
                        return;
                    }
                    $like = '%' . str_replace('%', '\\%', trim((string) $value)) . '%';
                    $q->where(function ($qq) use ($like): void {
                        $qq->where('name', 'like', $like)
                            ->orWhere('slug', 'like', $like);
                    });
                }),
            ])
            ->defaultSort(['sort_order', 'name'])
            ->limit($limit)
            ->get()
            ->map(fn($m) => [
                'id' => (int) $m->id,
                'name' => (string) $m->name,
                'slug' => (string) $m->slug,
            ]);

        $models = QueryBuilder::for(VehicleModel::class)
            ->select(['id', 'name', 'slug', 'make_id'])
            ->where('is_active', true)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($q, $value): void {
                    if (null === $value || '' === trim((string) $value)) {
                        return;
                    }
                    $like = '%' . str_replace('%', '\\%', trim((string) $value)) . '%';
                    $q->where(function ($qq) use ($like): void {
                        $qq->where('name', 'like', $like)
                            ->orWhere('slug', 'like', $like);
                    });
                }),
            ])
            ->defaultSort(['name'])
            ->limit($limit)
            ->get()
            ->map(fn($m) => [
                'id' => (int) $m->id,
                'name' => (string) $m->name,
                'slug' => (string) $m->slug,
                'make_id' => (int) $m->make_id,
            ]);

        $variants = QueryBuilder::for(Variant::class)
            ->select(['id', 'name', 'slug', 'model_id'])
            ->where('is_active', true)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($q, $value): void {
                    if (null === $value || '' === trim((string) $value)) {
                        return;
                    }
                    $like = '%' . str_replace('%', '\\%', trim((string) $value)) . '%';
                    $q->where(function ($qq) use ($like): void {
                        $qq->where('name', 'like', $like)
                            ->orWhere('slug', 'like', $like);
                    });
                }),
            ])
            ->defaultSort(['name'])
            ->limit($limit)
            ->get()
            ->map(fn($v) => [
                'id' => (int) $v->id,
                'name' => (string) $v->name,
                'slug' => (string) $v->slug,
                'model_id' => (int) $v->model_id,
            ]);

        return response()->json([
            'data' => [
                'makes' => $makes,
                'models' => $models,
                'variant' => $variants,
            ],
        ]);
    }
}
