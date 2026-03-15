<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Location;

use App\Http\Resources\Client\v1\Location\AreaResource;
use App\Models\Area;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class AreasController
{
    public function __invoke(Request $request): JsonResponse
    {

        $areas = QueryBuilder::for(Area::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    if ( ! empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::exact('city_id'),
            ])
            ->allowedSorts(['sort_order', 'name', 'created_at', 'id'])
            ->defaultSort(['-is_default', 'sort_order', 'id']);

        $areas = $request->has('per_page')
            ? $areas->paginate($request->integer('per_page'))->appends($request->query())
            : $areas->get();

        return AreaResource::collection($areas)
            ->additional(['message' => 'Areas list fetched successfully'])
            ->response();
    }
}
