<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Location;

use App\Http\Resources\Client\v1\Location\CountryResource;
use App\Models\Country;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class CountriesController
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = (int) ($request->integer('per_page') ?: 15);

        $countries = QueryBuilder::for(Country::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    if ( ! empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
            ])
            ->allowedSorts(['sort_order', 'name', 'created_at', 'id'])
            ->defaultSort(['-is_default', 'sort_order', 'id'])
            ->paginate($perPage)
            ->appends($request->query());

        return CountryResource::collection($countries)
            ->additional(['message' => 'Countries list fetched successfully'])
            ->response();
    }
}
