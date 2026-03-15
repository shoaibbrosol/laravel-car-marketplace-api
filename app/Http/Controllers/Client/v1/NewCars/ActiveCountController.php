<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ActiveCountController extends BaseController
{
    public function __invoke(): JsonResponse
    {
        $count = QueryBuilder::for(Variant::class)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->allowedFilters([
                // make: match by make slug or name via relationships
                AllowedFilter::callback('make', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => trim((string) $v), $value), fn($v) => '' !== $v))
                        : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('vehicleModel.make', function ($mq) use ($values): void {
                        $mq->whereIn('slug', array_map('strval', $values))
                            ->orWhereIn('name', array_map('strval', $values));
                    });
                }),

                // model: match by model slug or name
                AllowedFilter::callback('model', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => trim((string) $v), $value), fn($v) => '' !== $v))
                        : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('vehicleModel', function ($mq) use ($values): void {
                        $mq->whereIn('slug', array_map('strval', $values))
                            ->orWhereIn('name', array_map('strval', $values));
                    });
                }),

                // price range
                AllowedFilter::callback('price_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('price', '>=', (float) $value);
                }),
                AllowedFilter::callback('price_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $query->where('price', '<=', (float) $value);
                }),
            ])
            ->count();

        return response()->json([
            'count' => $count,
        ]);
    }
}
