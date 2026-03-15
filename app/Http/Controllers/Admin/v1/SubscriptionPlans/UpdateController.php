<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use App\Http\Requests\Admin\v1\SubscriptionPlans\UpdateRequest;
use App\Actions\Admin\v1\SubscriptionPlans\UpdateSubscriptionPlanAction;
use App\Http\Resources\Admin\v1\SubscriptionPlans\SubscriptionPlanResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(
        private UpdateSubscriptionPlanAction $updatePlan,
    ) {}

    public function __invoke(UpdateRequest $request, SubscriptionPlan $subscriptionPlan)
    {
        $plan = $this->updatePlan->handle(
            plan: $subscriptionPlan,
            payload: $request->payload(),
        );

        activity()
            ->performedOn($plan)
            ->causedBy(auth()->user())
            ->useLog('subscription_plan_updated')
            ->withProperties(['method' => 'subscription_plan_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' updated subscription plan ' . $plan->name);

        return response()->json([
            'message' => 'Subscription plan updated successfully',
            'data' => new SubscriptionPlanResource($plan->loadMissing(['entitlements'])),
        ], Response::HTTP_OK);
    }
}
