<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Location;

use App\Http\Resources\Client\v1\Location\CityResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class CitiesController
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->has('per_page');

        $cities = QueryBuilder::for(City::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    if ( ! empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                // AllowedFilter::exact('province_id'),
            ])
            ->when($request->province_id, function ($q) use ($request) {
                $q->where('province_id', $request->province_id);
            })
            ->allowedSorts(['sort_order', 'name', 'created_at', 'id'])
            ->defaultSort(['-is_default', 'sort_order', 'id']);

        $cities = $perPage
            ? $cities->paginate($request->integer('per_page'))->appends($request->query())
            : $cities->get();

        return CityResource::collection($cities)
            ->additional(['message' => 'Cities list fetched successfully'])
            ->response();
    }
}
