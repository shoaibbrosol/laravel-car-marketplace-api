<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Subscriptions;

use App\Models\Subscription;
use App\Http\Resources\Client\v1\Subscriptions\SubscriptionResource;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class ShowController
{
    public function __invoke(Subscription $subscription): JsonResponse
    {
        if ($subscription->user_id !== auth()->id()) {
            return new JsonResponse([
                'message' => 'Unauthorized',
            ], Response::HTTP_FORBIDDEN);
        }

        return new JsonResponse(new SubscriptionResource($subscription->loadMissing(['plan', 'entitlements', 'entitlements.product'])));
    }
}
