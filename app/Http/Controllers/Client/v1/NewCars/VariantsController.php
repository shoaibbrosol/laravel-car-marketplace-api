<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\QueryBuilder;

final class VariantsController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $modelSlug = trim((string) $request->query('model_slug', ''));
        $year = $request->query('year');

        if ('' === $modelSlug) {
            return response()->json([
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'The model_slug query parameter is required.',
                ],
            ], 422);
        }

        $base = QueryBuilder::for(Variant::class)
            ->with(['vehicleModel.make'])
            ->where('is_active', true)
            ->whereHas('vehicleModel', function (Builder $q) use ($modelSlug): void {
                $q->where('slug', $modelSlug)->where('is_active', true);
            })->defaultSort(['-is_default','sort_order']);

        if (null !== $year && '' !== $year) {
            $base->where('launch_year', (int) $year);
        }

        // Optional name filter via filter[name]
        $name = trim((string) $request->input('filter.name', ''));
        if ('' !== $name) {
            $base->where('name', 'like', "%{$name}%");
        }

        $variants = $base
            ->get()
            ->map(function (Variant $v) {
                $make = optional(optional($v->vehicleModel)->make);
                $model = optional($v->vehicleModel);
                return [
                    'id' => (int) $v->id,
                    'slug' => (string) $v->slug,
                    'name' => (string) $v->name,
                    'price' => $v->price ? (float) $v->price : null,
                    'launch_year' => $v->launch_year,
                    'is_default' => $v->is_default,
                    'make' => [
                        'id' => $make->id ?? null,
                        'name' => $make->name ?? null,
                        'slug' => $make->slug ?? null,
                    ],
                    'model' => [
                        'id' => $model->id ?? null,
                        'name' => $model->name ?? null,
                        'slug' => $model->slug ?? null,
                    ],
                ];
            })
            ->values();

        return response()->json([
            'data' => $variants,
        ]);
    }
}
