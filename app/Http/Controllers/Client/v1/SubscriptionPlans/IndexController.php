<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Client\v1\SubscriptionPlans\SubscriptionPlanCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $plans = QueryBuilder::for(SubscriptionPlan::class)
            ->where('status', 'active')
            ->allowedFilters([
                AllowedFilter::exact('billing_cycle_days'),
            ])
            ->allowedSorts([
                'price_per_cycle',
                'created_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('entitlements'),
                AllowedInclude::relationship('entitlements.product'),
                AllowedInclude::relationship('entitlements.product.module'),
            ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('price_per_cycle', 'asc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit')),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new SubscriptionPlanCollection($plans));
    }
}
