<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionProducts;

use App\Models\SubscriptionProduct;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductResource;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController
{
    public function __invoke(SubscriptionProduct $subscriptionProduct): JsonResponse
    {
        return new JsonResponse(new SubscriptionProductResource($subscriptionProduct->loadMissing(['module', 'planEntitlements'])));
    }
}
