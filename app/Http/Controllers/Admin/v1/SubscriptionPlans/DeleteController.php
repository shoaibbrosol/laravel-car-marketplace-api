<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use Symfony\Component\HttpFoundation\Response;

final class DeleteController
{
    public function __invoke(SubscriptionPlan $subscriptionPlan)
    {
        $subscriptionPlan->delete();

        activity()
            ->performedOn($subscriptionPlan)
            ->causedBy(auth()->user())
            ->useLog('subscription_plan_deleted')
            ->withProperties(['method' => 'subscription_plan_deleted', 'status' => 'success'])
            ->log(auth()->user()->name . ' deleted subscription plan ' . $subscriptionPlan->name);

        return response()->json([
            'message' => 'Subscription plan deleted successfully',
        ], Response::HTTP_OK);
    }
}
