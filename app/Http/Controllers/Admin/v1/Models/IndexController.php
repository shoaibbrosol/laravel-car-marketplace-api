<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Models\ModelCollection;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\AllowedFilter;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $models = QueryBuilder::for(VehicleModel::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $query->where(function ($w) use ($val) {
                            $w->where('name', 'like', "%{$val}%")
                                ->orWhere('display_name', 'like', "%{$val}%");
                        });
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::exact('year_id'),
                // Filter by Make (now one-to-one via make_id column)
                AllowedFilter::callback('make_id', function ($query, $value) {
                    $ids = is_array($value)
                        ? $value
                        : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => $v !== '');
                    $query->whereIn('make_id', $ids);
                }),
                AllowedFilter::callback('sub_category_id', function ($query, $value) {
                    $ids = is_array($value)
                        ? $value
                        : array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => $v !== '');
                    $query->whereHas('subCategories', function ($q) use ($ids) {
                        $q->whereIn('sub_categories.id', $ids);
                    });
                }),
                AllowedFilter::trashed(),
                AllowedFilter::exact('sort_order')
            ])
            ->allowedSorts([
                'name',
                'is_active',
                'sort_order',
                'created_at',
                'updated_at',
                'is_default'
            ])
            ->defaultSort('-id')
            ->allowedIncludes([
                AllowedInclude::relationship('year'),
                AllowedInclude::relationship('make'),
                AllowedInclude::relationship('subCategories'),
                AllowedInclude::relationship('variants'),
            ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit')),
                 ['*'],
                'page',
                 request()->get('page', 1)
            );

    return new JsonResponse(new ModelCollection($models));
    }
}
