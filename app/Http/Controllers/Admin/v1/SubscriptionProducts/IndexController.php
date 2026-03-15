<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionProducts;

use App\Filters\Admin\v1\SubscriptionProductSearchFilter;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductCollection;
use App\Models\SubscriptionProduct;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $resolveSortColumn = static function (Request $request): ?string {
            $sortRaw = (string) $request->query('sort', '');
            if ($sortRaw === '') {
                return null;
            }

            $sortKey = ltrim(explode(',', $sortRaw)[0] ?? '', '-');
            return match ($sortKey) {
                'price', 'amount' => 'price',
                default => null,
            };
        };

        $products = QueryBuilder::for(SubscriptionProduct::class)
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('type'),
                AllowedFilter::exact('module_id'),
                AllowedFilter::exact('is_featured'),
                AllowedFilter::exact('duration'),
                AllowedFilter::exact('rollover', 'is_rollover'),
                AllowedFilter::exact('is_rollover'),
                AllowedFilter::callback('price_range', function ($query, $value): void {
                    $min = null;
                    $max = null;

                    if (is_array($value)) {
                        $min = $value['min'] ?? null;
                        $max = $value['max'] ?? null;
                    } elseif (is_string($value)) {
                        $parts = array_map('trim', explode(',', $value));
                        $min = $parts[0] ?? null;
                        $max = $parts[1] ?? null;
                    }

                    if (null !== $min && '' !== (string) $min) {
                        $query->where('price', '>=', $min);
                    }
                    if (null !== $max && '' !== (string) $max) {
                        $query->where('price', '<=', $max);
                    }
                }),
                AllowedFilter::callback('priceRange', function ($query, $value): void {
                    $min = null;
                    $max = null;

                    if (is_array($value)) {
                        $min = $value['min'] ?? null;
                        $max = $value['max'] ?? null;
                    } elseif (is_string($value)) {
                        $parts = array_map('trim', explode(',', $value));
                        $min = $parts[0] ?? null;
                        $max = $parts[1] ?? null;
                    }

                    if (null !== $min && '' !== (string) $min) {
                        $query->where('price', '>=', $min);
                    }
                    if (null !== $max && '' !== (string) $max) {
                        $query->where('price', '<=', $max);
                    }
                }),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('code'),
                AllowedFilter::custom('search', new SubscriptionProductSearchFilter()),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'name',
                'type',
                'duration',
                'price',
                AllowedSort::field('amount', 'price'),
                'priority_level',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('module'),
                AllowedInclude::relationship('planEntitlements'),
            ])
            ->select((function () use ($request, $resolveSortColumn): array {
                if (! $request->filled('fields')) {
                    return ['*'];
                }

                $fields = array_values(array_filter(array_map('trim', explode(',', (string) $request->fields))));
                if (in_array('*', $fields, true)) {
                    return ['*'];
                }

                $sortColumn = $resolveSortColumn($request);
                if ($sortColumn !== null && !in_array($sortColumn, $fields, true)) {
                    $fields[] = $sortColumn;
                }

                return $fields;
            })())
            ->orderBy('priority_level', 'desc')
            ->orderBy('created_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit')),
                ['*'],
                'page',
                request()->get('page', 1),
            );

        return new JsonResponse(new SubscriptionProductCollection($products));
    }
}
