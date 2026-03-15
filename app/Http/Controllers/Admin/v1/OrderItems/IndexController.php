<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\OrderItems;

use App\Http\Resources\Admin\v1\OrderItems\OrderItemCollection;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $baseQuery = QueryBuilder::for(OrderItem::class)
            ->allowedFilters([
                AllowedFilter::exact('order_id'),
                AllowedFilter::exact('subscription_product_id'),
                AllowedFilter::callback('type', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->where('objectable_type', (string) $val);
                    }
                }),
                AllowedFilter::callback('status', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->where('meta_data->status', (string) $val);
                    }
                }),
                AllowedFilter::callback('price', function ($q, $value) use ($request): void {
                    $price = $request->input('filters.price', $request->input('filter.price', []));
                    $min = $price['min'] ?? null;
                    $max = $price['max'] ?? null;
                    if (null !== $min && '' !== $min) {
                        $q->where('price', '>=', (float) $min);
                    }
                    if (null !== $max && '' !== $max) {
                        $q->where('price', '<=', (float) $max);
                    }
                }),
                AllowedFilter::callback('discount', function ($q, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $bool = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                    if (true === $bool) {
                        $q->where('discount', '>', 0);
                    }
                    if (false === $bool) {
                        $q->where('discount', '<=', 0);
                    }
                }),
                AllowedFilter::callback('date_from', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->whereDate('created_at', '>=', (string) $val);
                    }
                }),
                AllowedFilter::callback('date_to', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->whereDate('created_at', '<=', (string) $val);
                    }
                }),
                AllowedFilter::callback('search', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ('' === $val) {
                        return;
                    }

                    $like = '%' . str_replace('%', '\\%', $val) . '%';
                    $q->where(function ($qq) use ($like): void {
                        $qq->where('id', 'like', $like)
                            ->orWhereHas('order', fn($o) => $o->where('order_number', 'like', $like));
                    });
                }),
            ])
            ->allowedSorts([
                'created_at',
                'updated_at',
                'price',
                'total_amount',
                'discount',
                'id',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('order'),
                AllowedInclude::relationship('order.customer'),
                AllowedInclude::relationship('subscriptionProduct'),
            ])
            ->defaultSort('-created_at')
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->getEloquentBuilder();

        $paginator = $baseQuery->paginate(
            (int) $request->get('per_page', config('app.pagination.limit', 10)),
            ['*'],
            'page',
            (int) $request->get('page', 1),
        );

        $dateFrom = $request->input('filter.date_from') ?? $request->input('filters.date_from') ?? $request->input('date_from');
        $dateTo = $request->input('filter.date_to') ?? $request->input('filters.date_to') ?? $request->input('date_to');
        $currentFrom = $dateFrom ? Carbon::parse((string) $dateFrom)->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $currentTo = $dateTo ? Carbon::parse((string) $dateTo)->endOfDay() : Carbon::now()->endOfDay();
        $days = max(1, (int) $currentFrom->diffInDays($currentTo));
        $prevFrom = (clone $currentFrom)->subDays($days + 1);
        $prevTo = (clone $currentFrom)->subDay()->endOfDay();

        $currentPeriodQuery = (clone $baseQuery)->whereBetween('created_at', [$currentFrom, $currentTo]);
        $previousPeriodQuery = (clone $baseQuery)->whereBetween('created_at', [$prevFrom, $prevTo]);

        $statusesQuery = (clone $baseQuery)
            ->select([])
            ->reorder()
            ->distinct()
            ->selectRaw("COALESCE(NULLIF(status, ''), JSON_UNQUOTE(JSON_EXTRACT(meta_data, '$.status'))) as status")
            ->where(function ($q): void {
                $q->whereNotNull('status')
                    ->orWhereNotNull('meta_data');
            });

        $availableStatuses = array_values(array_filter($statusesQuery->pluck('status')->all()));

        $statusCounts = [];
        foreach ($availableStatuses as $status) {
            $statusCounts[(string) $status] = (clone $currentPeriodQuery)
                ->where(function ($q) use ($status): void {
                    $q->where('status', (string) $status)
                        ->orWhere('meta_data->status', (string) $status);
                })
                ->count();
        }

        $prevTotal = (clone $previousPeriodQuery)->count();
        $prevByStatus = [];
        foreach ($availableStatuses as $status) {
            $prevByStatus[(string) $status] = (clone $previousPeriodQuery)
                ->where(function ($q) use ($status): void {
                    $q->where('status', (string) $status)
                        ->orWhere('meta_data->status', (string) $status);
                })
                ->count();
        }

        $request->attributes->set('available_statuses', $availableStatuses);
        $request->attributes->set('kpis', [
            'total' => ['value' => (clone $currentPeriodQuery)->count(), 'delta' => (clone $currentPeriodQuery)->count() - $prevTotal],
            'by_status' => [
                'value' => $statusCounts,
                'delta' => array_sum($statusCounts) - array_sum($prevByStatus),
            ],
        ]);

        return new JsonResponse(new OrderItemCollection($paginator));
    }
}
