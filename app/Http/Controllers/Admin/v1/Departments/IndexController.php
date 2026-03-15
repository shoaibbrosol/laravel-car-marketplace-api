<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Departments;

use App\Enums\Admin\v1\CacheKey;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Resources\Admin\v1\Departments\DepartmentCollection;
use App\Filters\Admin\v1\CustomFuzzyFilter;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $departments = QueryBuilder::for(Department::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::custom('search', new CustomFuzzyFilter),
                AllowedFilter::trashed()
            ])
            ->allowedIncludes(AllowedInclude::relationship('categories.subcategories'))
            ->allowedSorts(['name','display_name','created_at','updated_at','sort_order'])
            ->select(request()->fields?explode(',',request()->fields):['*'])
            ->orderBy('created_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                 request()->get('per_page', config('app.pagination.limit')),
                    ['*'],
                    'page',
                    request()->get('page', 1)
                );

        return new JsonResponse(new DepartmentCollection($departments));
    }
}
