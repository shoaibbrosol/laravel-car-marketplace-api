<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ActiveCountController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $base = QueryBuilder::for(Post::class)
            ->where('status', 'active')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            // Uncomment to enforce non-expired only
            // ->where(function ($q): void {
            //     $q->whereNull('post_expiry_date')
            //       ->orWhere('post_expiry_date', '>=', now());
            // })
            ->allowedFilters([
                // province_ids: filter by province via area.city.province_id or registered_province_id
                AllowedFilter::callback('province_ids', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => (int) $v, $value), fn($v) => $v > 0))
                        : array_values(array_filter(array_map(fn($v) => (int) trim((string) $v), explode(',', (string) $value)), fn($v) => $v > 0));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('area.city', function ($cq) use ($values): void {
                        $cq->whereIn('province_id', $values);
                    });
                }),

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
                    $query->where(function ($q) use ($values): void {
                        $q->whereHas('variant.vehicleModel.make', function ($mq) use ($values): void {
                            $mq->whereIn('slug', array_map('strval', $values))
                                ->orWhereIn('name', array_map('strval', $values));
                        });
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
                    $query->where(function ($q) use ($values): void {
                        $q->whereHas('variant.vehicleModel', function ($mq) use ($values): void {
                            $mq->whereIn('slug', array_map('strval', $values))
                                ->orWhereIn('name', array_map('strval', $values));
                        })
                            ->orWhereHas('vehicleModel', function ($mq) use ($values): void {
                                $mq->whereIn('slug', array_map('strval', $values))
                                    ->orWhereIn('name', array_map('strval', $values));
                            });
                    });
                }),

                // variant: match by variant slug or name
                AllowedFilter::callback('variant', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => trim((string) $v), $value), fn($v) => '' !== $v))
                        : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('variant', function ($vq) use ($values): void {
                        $vq->whereIn('slug', array_map('strval', $values))
                            ->orWhereIn('name', array_map('strval', $values));
                    });
                }),

                // subcategory: align with SearchController using only variant.subCategory
                AllowedFilter::callback('subcategory', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $values = is_array($value)
                        ? array_values(array_filter(array_map(fn($v) => trim((string) $v), $value), fn($v) => '' !== $v))
                        : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn($v) => '' !== $v));
                    if (empty($values)) {
                        return;
                    }
                    $query->whereHas('variant.subCategory', function ($q2) use ($values): void {
                        $q2->whereIn('slug', array_map('strval', $values))->where('is_active', true);
                    });
                }),

                // keyword (partial search)
                AllowedFilter::callback('search', function (Builder $query, $value): void {
                    if (null === $value) {
                        return;
                    }
                    $term = trim((string) $value);
                    if ('' === $term) {
                        return;
                    }
                    $like = '%' . str_replace('%', '\\%', $term) . '%';
                    $query->where(function ($q) use ($like): void {
                        $q->where('name', 'like', $like)
                            ->orWhere('year', 'like', $like)
                            ->orWhere('description', 'like', $like);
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
            ]);

        $count = $base->count();

        return response()->json([
            'count' => $count,
        ]);
    }
}
