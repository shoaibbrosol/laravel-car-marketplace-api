<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\NewCars;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\QueryBuilder;
use App\Models\VehicleModel;
use App\Models\Variant;
use App\Http\Resources\Client\v1\NewCars\ModelResource;

final class ModelShowController extends BaseController
{
    public function __invoke(Request $request, string $make_slug, string $model_slug)
    {
        $includes = array_filter(array_map('trim', explode(',', (string) $request->query('includes', 'media,variants,overview,specs,breadcrumbs'))));

        $model = QueryBuilder::for(VehicleModel::class)
            ->with(['make','medias'])
            ->where('is_active', true)
            ->where('slug', $model_slug)
            ->whereHas('make', function (Builder $mq) use ($make_slug) {
                $mq->where('slug', $make_slug)->where('is_active', true);
            })
            ->first();

        if (!$model) {
            return response()->json([
                'error' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Model not found for given slugs.'
                ]
            ], 404);
        }

        $variants = QueryBuilder::for(Variant::class)
            ->with([
                'medias' => function ($q) {
                    $q->where('is_active', true)
                        ->orderByDesc('is_thumbnail')
                        ->orderBy('sort_order');
                },
                'variantAttributeValues.attribute',
                'variantAttributeValues.attributeValue',
                'subCategory',
            ])
            ->where('is_active', true)
            ->whereHas('vehicleModel', function (Builder $q) use ($model) {
                $q->where('id', $model->id)->where('is_active', true);
            })
            ->orderBy('sort_order')
            ->get();

        return new ModelResource($model, $variants, $includes);
    }
}
