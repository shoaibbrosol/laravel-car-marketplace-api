<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Transactions\Payments;

use App\Http\Resources\Admin\v1\Transactions\Payments\PaymentCollection;
use App\Models\Payment;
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
        $baseQuery = QueryBuilder::for(Payment::class)
            ->allowedFilters([
                AllowedFilter::exact('order_id'),
                AllowedFilter::exact('payment_gateway_id'),
                AllowedFilter::callback('payment_method', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ('' === $val) {
                        return;
                    }

                    $q->whereHas('paymentGateway', function ($pg) use ($val): void {
                        $pg->where('slug', $val);
                    });
                }),
                AllowedFilter::partial('transaction_number'),
                AllowedFilter::exact('status'),
                AllowedFilter::callback('order_number', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ('' !== $val) {
                        $q->whereHas('order', fn($o) => $o->where('order_number', 'like', "%{$val}%"));
                    }
                }),
                AllowedFilter::callback('customer_contact', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ('' === $val) {
                        return;
                    }

                    $like = '%' . str_replace('%', '\\%', $val) . '%';
                    $q->whereHas('order.customer', function ($c) use ($like): void {
                        $c->where('phone_number', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhere('name', 'like', $like);
                    });
                }),
                AllowedFilter::callback('amount', function ($q, $value) use ($request): void {
                    $amount = $request->input('filters.amount', $request->input('filter.amount', []));
                    $min = $amount['min'] ?? null;
                    $max = $amount['max'] ?? null;
                    if (null !== $min && '' !== $min) {
                        $q->where('amount', '>=', (float) $min);
                    }
                    if (null !== $max && '' !== $max) {
                        $q->where('amount', '<=', (float) $max);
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
                AllowedFilter::callback('updated_from', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->whereDate('updated_at', '>=', (string) $val);
                    }
                }),
                AllowedFilter::callback('updated_to', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->whereDate('updated_at', '<=', (string) $val);
                    }
                }),
                AllowedFilter::callback('due_date', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null !== $val && '' !== $val) {
                        $q->whereDate("meta->due_date", '=', (string) $val);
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
                            ->orWhere('transaction_number', 'like', $like)
                            ->orWhereHas('order', fn($o) => $o->where('order_number', 'like', $like))
                            ->orWhereHas('order.customer', function ($c) use ($like): void {
                                $c->where('phone_number', 'like', $like)
                                    ->orWhere('email', 'like', $like)
                                    ->orWhere('name', 'like', $like);
                            });
                    });
                }),
            ])
            ->allowedSorts([
                'created_at',
                'updated_at',
                'amount',
                'status',
                'id',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('order'),
                AllowedInclude::relationship('order.customer'),
                AllowedInclude::relationship('paymentGateway'),
                AllowedInclude::relationship('medias'),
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

        $availableStatuses = ['pending', 'paid', 'failed'];

        $dateFrom = $request->input('filter.date_from') ?? $request->input('filters.date_from') ?? $request->input('date_from');
        $dateTo = $request->input('filter.date_to') ?? $request->input('filters.date_to') ?? $request->input('date_to');
        $currentFrom = $dateFrom ? Carbon::parse((string) $dateFrom)->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $currentTo = $dateTo ? Carbon::parse((string) $dateTo)->endOfDay() : Carbon::now()->endOfDay();
        $days = max(1, (int) $currentFrom->diffInDays($currentTo));
        $prevFrom = (clone $currentFrom)->subDays($days + 1);
        $prevTo = (clone $currentFrom)->subDay()->endOfDay();

        $currentPeriodQuery = (clone $baseQuery)->whereBetween('created_at', [$currentFrom, $currentTo]);
        $previousPeriodQuery = (clone $baseQuery)->whereBetween('created_at', [$prevFrom, $prevTo]);

        $statusCounts = [];
        foreach ($availableStatuses as $status) {
            $statusCounts[$status] = (clone $currentPeriodQuery)->where('status', $status)->count();
        }

        $prevTotal = (clone $previousPeriodQuery)->count();
        $prevByStatus = [];
        foreach ($availableStatuses as $status) {
            $prevByStatus[$status] = (clone $previousPeriodQuery)->where('status', $status)->count();
        }

        $kpis = [
            'total' => ['value' => (clone $currentPeriodQuery)->count(), 'delta' => (clone $currentPeriodQuery)->count() - $prevTotal],
            'by_status' => ['value' => $statusCounts, 'delta' => array_sum($statusCounts) - array_sum($prevByStatus)],
        ];

        $request->attributes->set('available_statuses', $availableStatuses);
        $request->attributes->set('kpis', $kpis);

        return new JsonResponse(new PaymentCollection($paginator));
    }
}
