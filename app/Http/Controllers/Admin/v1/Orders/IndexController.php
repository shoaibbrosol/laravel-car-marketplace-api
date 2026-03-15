<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Orders;

use App\Filters\Admin\v1\OrderSearchFilter;
use App\Http\Resources\Admin\v1\Orders\OrderCollection;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
            if ('' === $sortRaw) {
                return null;
            }

            $sortKey = ltrim(explode(',', $sortRaw)[0] ?? '', '-');
            return match ($sortKey) {
                'price', 'amount', 'total_amount' => 'total_amount',
                default => null,
            };
        };

        $applyTotalAmountRange = static function ($q, $payload): void {
            $min = null;
            $max = null;
            if (is_array($payload)) {
                $min = $payload['min'] ?? null;
                $max = $payload['max'] ?? null;
            } elseif (is_string($payload)) {
                $parts = array_map('trim', explode(',', $payload));
                if (count($parts) > 1) {
                    $min = $parts[0] ?? null;
                    $max = $parts[1] ?? null;
                } else {
                    $min = $payload;
                    $max = $payload;
                }
            } elseif (is_numeric($payload)) {
                $min = $payload;
                $max = $payload;
            }

            if (null !== $min && '' !== (string) $min) {
                $q->where('total_amount', '>=', (float) $min);
            }
            if (null !== $max && '' !== (string) $max) {
                $q->where('total_amount', '<=', (float) $max);
            }
        };

        $qb = QueryBuilder::for(Order::class)
            ->allowedFilters([
                AllowedFilter::partial('order_number'),
                AllowedFilter::exact('status'),
                AllowedFilter::callback('total_amount', function ($q, $value) use ($request, $applyTotalAmountRange): void {
                    $payload = $request->input('filters.total_amount', $request->input('filter.total_amount', null));
                    $payload ??= $value;

                    $applyTotalAmountRange($q, $payload);
                }),
                AllowedFilter::callback('amount', function ($q, $value) use ($applyTotalAmountRange): void {
                    $applyTotalAmountRange($q, $value);
                }),
                AllowedFilter::callback('price', function ($q, $value) use ($applyTotalAmountRange): void {
                    $applyTotalAmountRange($q, $value);
                }),
                AllowedFilter::callback('price_range', function ($q, $value) use ($applyTotalAmountRange): void {
                    $applyTotalAmountRange($q, $value);
                }),
                AllowedFilter::callback('payment_status', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null === $val || '' === $val) {
                        return;
                    }
                    $q->whereHas('payments', function ($qp) use ($val): void {
                        $qp->where('status', (string) $val);
                    });
                }),
                AllowedFilter::callback('is_settled', function ($q, $value) use ($request): void {
                    $payload = $request->input('filters.is_settled', $request->input('filter.is_settled', null));
                    $payload ??= $value;

                    $valRaw = is_array($payload) ? ($payload[0] ?? null) : $payload;
                    if (null === $valRaw || '' === $valRaw) {
                        return;
                    }

                    $val = filter_var($valRaw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if (null === $val) {
                        return;
                    }

                    if (true === $val) {
                        $q->where('settled_amount', '>', 0);

                        return;
                    }

                    $q->where(function ($q2): void {
                        $q2->whereNull('settled_amount')
                            ->orWhere('settled_amount', '<=', 0);
                    });
                }),
                AllowedFilter::exact('customer_id'),
                AllowedFilter::exact('user_id'),
                AllowedFilter::custom('search', new OrderSearchFilter()),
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
            ])
            ->allowedSorts([
                'id',
                'order_number',
                'total_amount',
                AllowedSort::field('price', 'total_amount'),
                AllowedSort::field('amount', 'total_amount'),
                'status',
                'payment_status',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('customer'),
                AllowedInclude::relationship('orderItems'),
                AllowedInclude::relationship('payments'),
                AllowedInclude::relationship('payments.paymentGateway'),
            ])
            ->defaultSort('-id')
            ->select((function () use ($request, $resolveSortColumn): array {
                if ( ! $request->filled('fields')) {
                    return ['*'];
                }

                $fields = array_values(array_filter(array_map('trim', explode(',', (string) $request->fields))));
                if (in_array('*', $fields, true)) {
                    return ['*'];
                }

                $sortColumn = $resolveSortColumn($request);
                if (null !== $sortColumn && ! in_array($sortColumn, $fields, true)) {
                    $fields[] = $sortColumn;
                }

                foreach (['settled_order', 'settled_amount'] as $requiredField) {
                    if ( ! in_array($requiredField, $fields, true)) {
                        $fields[] = $requiredField;
                    }
                }

                return $fields;
            })())
            ->getEloquentBuilder();

        $paginator = (clone $qb)->paginate(
            (int) $request->get('per_page', config('app.pagination.limit', 10)),
            ['*'],
            'page',
            (int) $request->get('page', 1),
        );

        $availableStatuses = ['pending', 'accepted', 'rejected', 'completed'];
        $availablePaymentStatuses = ['pending', 'paid', 'failed'];

        $dateFrom = $request->input('filter.date_from') ?? $request->input('filters.date_from') ?? $request->input('date_from');
        $dateTo = $request->input('filter.date_to') ?? $request->input('filters.date_to') ?? $request->input('date_to');
        $currentFrom = $dateFrom ? Carbon::parse((string) $dateFrom)->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $currentTo = $dateTo ? Carbon::parse((string) $dateTo)->endOfDay() : Carbon::now()->endOfDay();
        $days = max(1, (int) $currentFrom->diffInDays($currentTo));
        $prevFrom = (clone $currentFrom)->subDays($days + 1);
        $prevTo = (clone $currentFrom)->subDay()->endOfDay();

        $currentPeriodQuery = (clone $qb)->whereBetween('created_at', [$currentFrom, $currentTo]);
        $previousPeriodQuery = (clone $qb)->whereBetween('created_at', [$prevFrom, $prevTo]);

        $statusCounts = [];
        foreach ($availableStatuses as $status) {
            $statusCounts[$status] = (clone $currentPeriodQuery)->where('status', $status)->count();
        }

        $paymentStatusCounts = [];
        foreach ($availablePaymentStatuses as $paymentStatus) {
            $paymentStatusCounts[$paymentStatus] = (clone $currentPeriodQuery)
                ->whereHas('payments', function ($qp) use ($paymentStatus): void {
                    $qp->where('status', $paymentStatus);
                })
                ->count();
        }

        $prevTotal = (clone $previousPeriodQuery)->count();
        $prevByStatus = [];
        foreach ($availableStatuses as $status) {
            $prevByStatus[$status] = (clone $previousPeriodQuery)->where('status', $status)->count();
        }
        $prevByPaymentStatus = [];
        foreach ($availablePaymentStatuses as $paymentStatus) {
            $prevByPaymentStatus[$paymentStatus] = (clone $previousPeriodQuery)
                ->whereHas('payments', function ($qp) use ($paymentStatus): void {
                    $qp->where('status', $paymentStatus);
                })
                ->count();
        }

        $request->attributes->set('available_statuses', [
            'status' => $availableStatuses,
            'payment_status' => $availablePaymentStatuses,
        ]);
        $request->attributes->set('kpis', [
            'total' => ['value' => (clone $currentPeriodQuery)->count(), 'delta' => (clone $currentPeriodQuery)->count() - $prevTotal],
            'by_status' => ['value' => $statusCounts, 'delta' => array_sum($statusCounts) - array_sum($prevByStatus)],
            'by_payment_status' => ['value' => $paymentStatusCounts, 'delta' => array_sum($paymentStatusCounts) - array_sum($prevByPaymentStatus)],
        ]);

        return new JsonResponse(new OrderCollection($paginator));
    }
}
