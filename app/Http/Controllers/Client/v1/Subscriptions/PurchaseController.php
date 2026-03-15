<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Subscriptions;

use App\Http\Requests\Client\v1\Subscriptions\PurchaseRequest;
use App\Actions\Client\v1\Subscriptions\PurchaseSubscriptionAction;
use App\Http\Resources\Client\v1\Subscriptions\SubscriptionResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class PurchaseController
{
    public function __construct(
        private PurchaseSubscriptionAction $purchaseSubscription,
    ) {}

    public function __invoke(PurchaseRequest $request)
    {
        $subscription = $this->purchaseSubscription->handle(
            userId: auth()->id(),
            payload: $request->payload(),
        );

        activity()
            ->performedOn($subscription)
            ->causedBy(auth()->user())
            ->useLog('subscription_purchased')
            ->withProperties(['method' => 'subscription_purchased', 'status' => 'success'])
            ->log(auth()->user()->name . ' purchased subscription plan ' . $subscription->plan->name);

        return response()->json([
            'message' => 'Subscription purchased successfully',
            'data' => new SubscriptionResource($subscription->loadMissing(['plan', 'entitlements'])),
        ], Response::HTTP_CREATED);
    }
}
