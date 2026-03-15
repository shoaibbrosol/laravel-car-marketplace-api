<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionPlans;

use App\Http\Requests\Admin\v1\SubscriptionPlans\StoreRequest;
use App\Actions\Admin\v1\SubscriptionPlans\CreateSubscriptionPlanAction;
use App\Http\Resources\Admin\v1\SubscriptionPlans\SubscriptionPlanResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class StoreController
{
    public function __construct(
        private CreateSubscriptionPlanAction $createPlan,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $plan = $this->createPlan->handle(
            payload: $request->payload(),
        );

        activity()
            ->performedOn($plan)
            ->causedBy(auth()->user())
            ->useLog('subscription_plan_created')
            ->withProperties(['method' => 'subscription_plan_created', 'status' => 'success'])
            ->log(auth()->user()->name . ' created subscription plan ' . $plan->name);

        return response()->json([
            'message' => 'Subscription plan created successfully',
            'data' => new SubscriptionPlanResource($plan->loadMissing(['entitlements'])),
        ], Response::HTTP_CREATED);
    }
}
