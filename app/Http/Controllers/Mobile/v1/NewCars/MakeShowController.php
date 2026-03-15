<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\NewCars;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;
use App\Models\Make;
use App\Models\VehicleModel;
use App\Models\Variant;
use App\Http\Resources\Mobile\v1\NewCars\MakeShowResource;

final class MakeShowController extends BaseController
{
    public function __invoke(Request $request, string $make_slug): JsonResponse
    {
        $includes = array_filter(array_map('trim', explode(',', (string) $request->query('includes', 'media,summary,prices,new_models,competitors,breadcrumbs'))));

        $make = QueryBuilder::for(Make::class)
            ->with(['media'])
            ->where('is_active', true)
            ->where('slug', $make_slug)
            ->first();

        if (!$make) {
            return response()->json([
                'error' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Make not found for given slug.'
                ]
            ], 404);
        }

        $models = QueryBuilder::for(VehicleModel::class)
            ->with(['medias'])
            ->where('make_id', $make->id)
            ->orderBy('sort_order')
            ->select(['id','name','slug','is_active','sort_order','make_id'])
            ->get();

        $variants = QueryBuilder::for(Variant::class)
            ->with([
                'medias' => function ($q) {
                    $q->where('is_active', true)
                      ->orderByDesc('is_thumbnail')
                      ->orderBy('sort_order');
                },
                'vehicleModel:id,make_id',
            ])
            ->where('is_active', true)
            ->whereHas('vehicleModel', function (Builder $q) use ($make) {
                $q->where('make_id', $make->id);
            })
            ->get();

        $competitors = QueryBuilder::for(Make::class)
            ->with(['media'])
            ->where('is_active', true)
            ->where('is_default', true)
            ->where('id', '!=', $make->id)
            ->orderBy('sort_order')
            ->select(['id','name','slug','icon'])
            ->get();

        return new JsonResponse(new MakeShowResource($make, $models, $variants, $includes, $competitors));
    }
}
