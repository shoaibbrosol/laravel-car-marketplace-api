<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Location;

use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Location\ProvinceResource;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ProvincesController
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = (int) ($request->integer('per_page') ?: 15);

        $provinces = QueryBuilder::for(Province::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    if (!empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('country_id'),
            ])
            ->allowedSorts(['sort_order', 'name', 'created_at'])
            ->defaultSort('sort_order')
            ->defaultSort('name')
            ->paginate($perPage)
            ->appends($request->query());

        return ProvinceResource::collection($provinces)
            ->additional(['message' => 'Provinces list fetched successfully'])
            ->response();
    }
}
