<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Location;

use App\Models\Area;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Location\AreaResource;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class AreasController
{
    public function __invoke(Request $request): JsonResponse
    {
        // $perPage = (int) ($request->integer('per_page') ?: 15);

        $areas = QueryBuilder::for(Area::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    if (!empty($value)) {
                        $query->where('name', 'like', "%{$value}%");
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('city_id'),
            ])
            ->with('city')
            ->allowedSorts(['sort_order', 'name', 'created_at'])
            ->defaultSort('sort_order')
            ->defaultSort('name')
            ->get();
            // ->paginate($perPage)
            // ->appends($request->query());

        return AreaResource::collection($areas)
            ->additional(['message' => 'Areas list fetched successfully'])
            ->response();
    }
}
