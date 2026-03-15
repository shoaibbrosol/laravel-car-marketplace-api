<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Subscriptions;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Client\v1\Subscriptions\SubscriptionCollection;
use Spatie\QueryBuilder\AllowedInclude;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $now = now();

        $subscriptions = QueryBuilder::for(Subscription::class)
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('start_date', '<=', $now)
            ->where('end_date', '>', $now)
            ->allowedSorts([
                'start_date',
                'end_date',
                'created_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('plan'),
                AllowedInclude::relationship('entitlements'),
                AllowedInclude::relationship('entitlements.product'),
            ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('created_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit')),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        $subscriptions->getCollection()->loadMissing([
            'entitlements.product',
        ]);

        $productSummary = $subscriptions->getCollection()
            ->flatMap(fn(Subscription $subscription) => $subscription->entitlements->map(fn($entitlement) => [
                'product_id' => $entitlement->product_id,
                'product' => $entitlement->relationLoaded('product') ? $entitlement->product : null,
                'expiring_unit' => (int) $entitlement->expiring_unit,
                'used_quantity' => (int) $entitlement->used_quantity,
                'remaining_quantity' => (int) $entitlement->remaining_quantity,
                'start_date' => $subscription->start_date,
                'end_date' => $subscription->end_date,
            ]))
            ->groupBy('product_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'product_id' => (int) $first['product_id'],
                    'product' => $first['product'] ? [
                        'id' => (string) $first['product']->id,
                        'name' => $first['product']->name,
                        'code' => $first['product']->code,
                        'type' => $first['product']->type,
                    ] : null,
                    'total_expiring_unit' => $items->sum('expiring_unit'),
                    'total_used_quantity' => $items->sum('used_quantity'),
                    'total_remaining_quantity' => $items->sum('remaining_quantity'),
                    'start_date' => optional($items->min('start_date'))?->toDateTimeString(),
                    'end_date' => optional($items->max('end_date'))?->toDateTimeString(),
                ];
            })
            ->values()
            ->all();

        return new JsonResponse(new SubscriptionCollection($subscriptions, [
            'product_summary' => $productSummary,
        ]));
    }
}
