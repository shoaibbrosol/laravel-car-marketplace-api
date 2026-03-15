<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionProducts;

use App\Models\SubscriptionProduct;
use App\Http\Requests\Admin\v1\SubscriptionProducts\ToggleStatusRequest;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductResource;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final readonly class ToggleStatusController
{
    public function __invoke(ToggleStatusRequest $request, SubscriptionProduct $subscriptionProduct)
    {
        $currentStatus = $subscriptionProduct->status;
        $newStatus = $request->validated()['status'];

        // Only toggle if the status is actually different
        if ($currentStatus !== $newStatus) {
            $subscriptionProduct->update(['status' => $newStatus]);

            activity()
                ->performedOn($subscriptionProduct)
                ->causedBy(Auth::user())
                ->useLog('subscription_product_status_toggled')
                ->withProperties([
                    'method' => 'subscription_product_status_toggled',
                    'status' => 'success',
                    'old_status' => $currentStatus,
                    'new_status' => $newStatus,
                ])
                ->log(Auth::user()->name . ' toggled subscription product ' . $subscriptionProduct->name . ' status from ' . $currentStatus . ' to ' . $newStatus);
        }

        return response()->json([
            'message' => 'Subscription product status updated successfully',
            'data' => new SubscriptionProductResource($subscriptionProduct),
        ], Response::HTTP_OK);
    }
}
