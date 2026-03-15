<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Subscriptions;

use App\Actions\Client\v1\Subscriptions\ConsumeSubscriptionEntitlementAction;
use App\Http\Requests\Client\v1\Subscriptions\ConsumeRequest;
use App\Http\Resources\Client\v1\Subscriptions\SubscriptionResource;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final readonly class ConsumeController
{
    public function __construct(
        private ConsumeSubscriptionEntitlementAction $consumeEntitlement,
    ) {}

    public function __invoke(ConsumeRequest $request)
    {
        try {
            $subscription = $this->consumeEntitlement->handle(
                userId: auth()->id(),
                payload: $request->payload(),
            );
        } catch (HttpExceptionInterface $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], $e->getStatusCode(), $e->getHeaders());
        }

        activity()
            ->performedOn($subscription)
            ->causedBy(auth()->user())
            ->useLog('subscription_entitlement_consumed')
            ->withProperties(['method' => 'subscription_entitlement_consumed', 'status' => 'success'])
            ->log(auth()->user()->name . ' consumed subscription entitlement for product ' . $request->input('product_slug'));

        return response()->json([
            'message' => 'Subscription entitlement consumed successfully',
            'data' => new SubscriptionResource($subscription->loadMissing(['plan', 'entitlements', 'entitlements.product'])),
        ], Response::HTTP_OK);
    }
}
