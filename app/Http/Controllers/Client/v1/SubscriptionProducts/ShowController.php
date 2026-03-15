<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\SubscriptionProducts;

use App\Http\Resources\Client\v1\SubscriptionProducts\SubscriptionProductResource;
use App\Models\SubscriptionProduct;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController
{
    public function __invoke(SubscriptionProduct $subscriptionProduct): JsonResponse
    {
        return new JsonResponse(
            new SubscriptionProductResource($subscriptionProduct->loadMissing(['module']))
        );
    }
}
