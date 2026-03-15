<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionPlans;

use App\Http\Requests\Admin\v1\SubscriptionPlans\ToggleStatusRequest;
use App\Http\Resources\Admin\v1\SubscriptionPlans\SubscriptionPlanResource;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final readonly class ToggleStatusController
{
    public function __invoke(ToggleStatusRequest $request, SubscriptionPlan $subscriptionPlan)
    {
        $currentStatus = $subscriptionPlan->status;
        $newStatus = $request->validated()['status'];

        if ($currentStatus !== $newStatus) {
            $subscriptionPlan->update(['status' => $newStatus]);

            activity()
                ->performedOn($subscriptionPlan)
                ->causedBy(Auth::user())
                ->useLog('subscription_plan_status_toggled')
                ->withProperties([
                    'method' => 'subscription_plan_status_toggled',
                    'status' => 'success',
                    'old_status' => $currentStatus,
                    'new_status' => $newStatus,
                ])
                ->log(Auth::user()->name . ' toggled subscription plan ' . $subscriptionPlan->name . ' status from ' . $currentStatus . ' to ' . $newStatus);
        }

        return response()->json([
            'message' => 'Subscription plan status updated successfully',
            'data' => new SubscriptionPlanResource($subscriptionPlan),
        ], Response::HTTP_OK);
    }
}
