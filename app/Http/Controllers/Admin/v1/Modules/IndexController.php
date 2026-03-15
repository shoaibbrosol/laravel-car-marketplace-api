<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Modules;

use App\Http\Resources\Admin\v1\Modules\ModuleCollection;
use App\Models\Module;
use App\Filters\Admin\v1\ModuleSearchFilter;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $modules = QueryBuilder::for(Module::class)
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('category'),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('description'),
                AllowedFilter::partial('code'),
                AllowedFilter::custom('search', new ModuleSearchFilter),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'name',
                'description',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes(['products'])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('created_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit')),
                ['*'],
                'page',
                request()->get('page', 1),
            );

        return new JsonResponse(new ModuleCollection($modules));
    }
}
