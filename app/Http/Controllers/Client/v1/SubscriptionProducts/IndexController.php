<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\SubscriptionProducts;

use App\Http\Resources\Client\v1\SubscriptionProducts\SubscriptionProductCollection;
use App\Models\SubscriptionProduct;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $products = QueryBuilder::for(SubscriptionProduct::class)
            ->allowedFilters([
                AllowedFilter::exact('module_id'),
                AllowedFilter::exact('type'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('is_featured'),
                AllowedFilter::exact('slug'),
            ])
            ->allowedSorts([
                'price',
                'priority_level',
                'created_at',
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('module'),
            ])
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->orderBy('priority_level', 'asc')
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
