<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionProducts;

use App\Models\SubscriptionProduct;
use Symfony\Component\HttpFoundation\Response;

final class DeleteController
{
    public function __invoke(SubscriptionProduct $subscriptionProduct)
    {
        $subscriptionProduct->delete();

        activity()
            ->performedOn($subscriptionProduct)
            ->causedBy(auth()->user())
            ->useLog('subscription_product_deleted')
            ->withProperties(['method' => 'subscription_product_deleted', 'status' => 'success'])
            ->log(auth()->user()->name . ' deleted subscription product ' . $subscriptionProduct->name);

        return response()->json([
            'message' => 'Subscription product deleted successfully',
        ], Response::HTTP_OK);
    }
}
