<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\SubscriptionPlans\SubscriptionPlanCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $plans = QueryBuilder::for(SubscriptionPlan::class)
            ->allowedFilters([
                AllowedFilter::exact('billing_cycle_days'),
                AllowedFilter::partial('name'),
                AllowedFilter::partial('code'),
                AllowedFilter::trashed()
            ])
            ->allowedSorts([
                'name',
                'price_per_cycle',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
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

        return new JsonResponse(new SubscriptionPlanCollection($plans));
    }
}
