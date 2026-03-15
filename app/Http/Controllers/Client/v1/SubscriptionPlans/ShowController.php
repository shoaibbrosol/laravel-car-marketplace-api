<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use App\Http\Resources\Client\v1\SubscriptionPlans\SubscriptionPlanResource;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController
{
    public function __invoke(SubscriptionPlan $subscriptionPlan): JsonResponse
    {
        return new JsonResponse(new SubscriptionPlanResource($subscriptionPlan->loadMissing(['entitlements', 'entitlements.product', 'entitlements.product.module'])));
    }
}
