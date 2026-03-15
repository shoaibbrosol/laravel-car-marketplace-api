<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Location;

use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Location\CityResource;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class CitiesController
{
    public function __invoke(Request $request): JsonResponse
    {
        // $perPage = (int) ($request->integer('per_page') ?: 15);

        $cities = QueryBuilder::for(City::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    if (!empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('province_id'),
            ])
            ->allowedSorts(['sort_order', 'name', 'created_at'])
            ->defaultSort('sort_order')
            ->defaultSort('name')
            ->get();

        return CityResource::collection($cities)
            ->additional(['message' => 'Cities list fetched successfully'])
            ->response();
    }
}
