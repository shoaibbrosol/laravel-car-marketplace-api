<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionEntitlementUsageHistories;

use App\Http\Resources\Admin\v1\SubscriptionEntitlementUsageHistories\SubscriptionEntitlementUsageHistoryCollection;
use App\Models\SubscriptionEntitlementUsageHistory;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $histories = QueryBuilder::for(SubscriptionEntitlementUsageHistory::class)
            ->allowedFilters([
                AllowedFilter::exact('user_id'),
                AllowedFilter::exact('subscription_id'),
                AllowedFilter::exact('subscription_entitlement_id'),
                AllowedFilter::exact('product_id'),
                AllowedFilter::exact('product_slug'),
            ])
            ->allowedSorts([
                'id',
                'created_at',
                'quantity',
                'user_id',
                'subscription_id',
                'product_id',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('user'),
                AllowedInclude::relationship('subscription'),
                AllowedInclude::relationship('subscriptionEntitlement'),
                AllowedInclude::relationship('product'),
            ])
            ->defaultSort('-id')
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->getEloquentBuilder()
            ->paginate(
                (int) $request->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                (int) $request->get('page', 1)
            );

        return new JsonResponse(new SubscriptionEntitlementUsageHistoryCollection($histories));
    }
}
