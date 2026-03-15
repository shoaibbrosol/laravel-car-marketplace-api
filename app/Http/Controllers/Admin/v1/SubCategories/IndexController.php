<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Enums\Admin\v1\CacheKey;
use App\Filters\Admin\v1\CustomFuzzyFilter;
use App\Models\Department;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryCollection;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $subCategories = QueryBuilder::for(\App\Models\SubCategory::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::exact('category_id'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::custom('search', new CustomFuzzyFilter),
                AllowedFilter::trashed(),
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('category.department'),
                AllowedInclude::relationship('makes'), // ✅ includes Make relationship
            ])
            ->allowedSorts([
                'name', 'display_name', 'created_at', 'updated_at', 'sort_order',
            ])
            ->select(
                $request->filled('fields')
                    ? explode(',', $request->fields)
                    : ['*']
            )
            ->orderBy('created_at', 'desc')
            ->paginate(
                $request->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                $request->get('page', 1)
            );

        return new JsonResponse(new SubCategoryCollection($subCategories));
    }

}
