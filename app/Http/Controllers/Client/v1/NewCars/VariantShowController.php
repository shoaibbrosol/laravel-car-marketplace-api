<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Resources\Client\v1\NewCars\VariantResource;
// dummy_12@example.com
final class VariantShowController extends BaseController
{
    public function __invoke(Request $request, string $make_slug, string $model_slug, string $variant_slug)
    {
        $includes = array_filter(array_map('trim', explode(',', (string) $request->query('includes', 'media,prices,breadcrumbs,specifications,features,colors'))));

        $variant = QueryBuilder::for(Variant::class)
            ->with([
                'vehicleModel.make',
                'vehicleModel.make.media',
                'subCategory.category',
                'subCategory.media',
                'medias' => function ($q) {
                    $q->where('is_active', true)
                        ->orderByDesc('is_thumbnail')
                        ->orderBy('sort_order');
                },
                'variantAttributeValues.attribute',
                'variantAttributeValues.attributeValue',
            ])
            ->where('is_active', true)
            ->where('slug', $variant_slug)
            ->whereHas('vehicleModel', function (Builder $q) use ($model_slug, $make_slug) {
                $q->where('slug', $model_slug)
                  ->where('is_active', true)
                  ->whereHas('make', function (Builder $mq) use ($make_slug) {
                      $mq->where('slug', $make_slug)->where('is_active', true);
                  });
            })
            ->first();

        if (!$variant) {
            return response()->json([
                'error' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Variant not found for given slugs.'
                ]
            ], 404);
        }

        return new VariantResource($variant, $request->query('includes'));
    }

    private function formatPricePKR(float $value): string
    {
        if ($value >= 1000000) {
            return 'PKR ' . round($value / 1000000, 2) . ' Million';
        }
        if ($value >= 100000) {
            return 'PKR ' . number_format((int) $value);
        }
        return 'PKR ' . number_format((int) $value);
    }
}
