<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Makes;

use App\Models\Make;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedInclude;
use App\Filters\Admin\v1\SubCatFilter;
use App\Filters\Admin\v1\MakeSearchFilter;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Makes\MakeCollection;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $makes = QueryBuilder::for(Make::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::exact('year_id'),
                AllowedFilter::custom('subCategories', new SubCatFilter),
                AllowedFilter::custom('search', new MakeSearchFilter),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts(['name', 'updated_at', 'created_at', 'is_default' , 'sort_order'])
            ->allowedIncludes([
                    AllowedInclude::relationship('vehicleModels'),
                    AllowedInclude::relationship('subCategories'),
                ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('created_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new MakeCollection($makes));
    }
}
