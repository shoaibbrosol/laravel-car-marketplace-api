<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Location;

use App\Http\Resources\Client\v1\Location\ProvinceResource;
use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
                    if ( ! empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::exact('country_id'),
            ])
            ->allowedSorts(['sort_order', 'name', 'created_at', 'id'])
            ->defaultSort(['-is_default', 'sort_order', 'id'])
            ->paginate($perPage)
            ->appends($request->query());

        return ProvinceResource::collection($provinces)
            ->additional(['message' => 'Provinces list fetched successfully'])
            ->response();
    }
}
