<?php

namespace App\Http\Controllers\Admin\v1\Subsrciptions;

use App\Http\Resources\Admin\v1\Subscriptions\SubscriptionCollection;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class IndexController
{
    public function __invoke(Request $request)
    {
        $qb = QueryBuilder::for(Subscription::class)
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('plan_id'),
                AllowedFilter::exact('order_id'),
                AllowedFilter::exact('user_id'),
                AllowedFilter::callback('order_number', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $q->whereHas('order', fn($o) => $o->where('order_number', 'like', "%{$val}%"));
                    }
                }),
                AllowedFilter::callback('customer_contact', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val === '') {
                        return;
                    }

                    $like = '%' . str_replace('%', '\\%', $val) . '%';
                    $q->whereHas('user', function ($u) use ($like): void {
                        $u->where('phone_number', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhere('name', 'like', $like);
                    });
                }),
                AllowedFilter::callback('price', function ($q, $value) use ($request): void {
                    $price = $request->input('filters.price', $request->input('filter.price', []));
                    $min = $price['min'] ?? null;
                    $max = $price['max'] ?? null;
                    if ($min !== null && $min !== '') {
                        $q->where('price', '>=', (float) $min);
                    }
                    if ($max !== null && $max !== '') {
                        $q->where('price', '<=', (float) $max);
                    }
                }),
                AllowedFilter::callback('timeline_from', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($val !== null && $val !== '') {
                        $q->whereDate('start_date', '>=', (string) $val);
                    }
                }),
                AllowedFilter::callback('timeline_to', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($val !== null && $val !== '') {
                        $q->whereDate('end_date', '<=', (string) $val);
                    }
                }),
                AllowedFilter::callback('date_from', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($val !== null && $val !== '') {
                        $q->whereDate('created_at', '>=', (string) $val);
                    }
                }),
                AllowedFilter::callback('date_to', function ($q, $value): void {
                    $val = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($val !== null && $val !== '') {
                        $q->whereDate('created_at', '<=', (string) $val);
                    }
                }),
                AllowedFilter::callback('search', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val === '') {
                        return;
                    }

                    $like = '%' . str_replace('%', '\\%', $val) . '%';
                    $q->where(function ($qq) use ($like): void {
                        $qq->where('id', 'like', $like)
                            ->orWhereHas('order', fn($o) => $o->where('order_number', 'like', $like))
                            ->orWhereHas('user', function ($u) use ($like): void {
                                $u->where('phone_number', 'like', $like)
                                    ->orWhere('email', 'like', $like)
                                    ->orWhere('name', 'like', $like);
                            });
                    });
                }),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'id',
                'price',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('plan'),
                AllowedInclude::relationship('entitlements'),
                AllowedInclude::relationship('order'),
                AllowedInclude::relationship('user'),
            ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->defaultSort('-created_at')
            ->getEloquentBuilder();

        $paginator = (clone $qb)->paginate(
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

        $currentPeriodQuery = (clone $qb)->whereBetween('created_at', [$currentFrom, $currentTo]);
        $previousPeriodQuery = (clone $qb)->whereBetween('created_at', [$prevFrom, $prevTo]);

        $availableStatuses = Subscription::STATUSES;
        $statusCounts = [];
        foreach ($availableStatuses as $status) {
            $statusCounts[$status] = (clone $currentPeriodQuery)->where('status', $status)->count();
        }

        $prevTotal = (clone $previousPeriodQuery)->count();
        $prevByStatus = [];
        foreach ($availableStatuses as $status) {
            $prevByStatus[$status] = (clone $previousPeriodQuery)->where('status', $status)->count();
        }

        $request->attributes->set('available_statuses', $availableStatuses);
        $request->attributes->set('kpis', [
            'total' => ['value' => (clone $currentPeriodQuery)->count(), 'delta' => (clone $currentPeriodQuery)->count() - $prevTotal],
            'by_status' => ['value' => $statusCounts, 'delta' => array_sum($statusCounts) - array_sum($prevByStatus)],
        ]);

        return new JsonResponse(new SubscriptionCollection($paginator));
    }
}
