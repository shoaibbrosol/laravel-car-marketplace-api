<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Models\Brand;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Brands\BrandCollection;
use App\Filters\Admin\v1\BrandSearchFilter;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $brands = QueryBuilder::for(Brand::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_featured'),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::custom('search', new BrandSearchFilter),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'name',
                'display_name',
                'is_active',
                'is_featured',
                'sort_order',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('subCategories'),
            ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('created_at', 'desc')
            ->orderBy('name', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new BrandCollection($brands));
    }
}
