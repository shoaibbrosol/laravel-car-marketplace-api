<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Categories;

use App\Enums\Admin\v1\CacheKey;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Categories\CategoryCollection;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\AllowedFilter;
use App\Filters\Admin\v1\CategorySearchFilter;
use App\Filters\Admin\v1\CategoryDepartmentFilter;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $categories = QueryBuilder::for(Category::class)
                ->allowedFilters([
                        AllowedFilter::exact('is_active'),
                        AllowedFilter::partial('name'),
                        AllowedFilter::partial('display_name'),
                        AllowedFilter::exact('is_default'),
                        AllowedFilter::custom('department', new CategoryDepartmentFilter),
                        AllowedFilter::custom('search', new CategorySearchFilter),
                        AllowedFilter::trashed()
                    ])
                ->allowedSorts([
                    'name',
                    'created_at',
                    'updated_at',
                    'sort_order',
                ])
                ->allowedIncludes([
                    AllowedInclude::relationship('department'),
                    AllowedInclude::relationship('subCategories'),
                ])->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
                    ->orderBy('created_at', 'desc')
                    ->getEloquentBuilder()
                    ->paginate(
                        request()->get('per_page', config('app.pagination.limit')),
                         ['*'],
                        'page',
                         request()->get('page', 1)
                    );

            return new JsonResponse(new CategoryCollection($categories));
    }

}
