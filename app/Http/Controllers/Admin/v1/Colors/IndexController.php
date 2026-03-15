<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Colors;

use App\Models\Color;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $colors = QueryBuilder::for(Color::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::partial('slug'),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'name',
                'display_name',
                'is_active',
                'is_default',
                'sort_order',
                'created_at',
                'updated_at',
            ])
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse($colors);
    }
}
