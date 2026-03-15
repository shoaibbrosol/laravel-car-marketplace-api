<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Orders;

use App\Http\Resources\Admin\v1\Orders\OrderResource;
use App\Models\Order;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController
{
    public function __invoke(Request $request, Order $order): JsonResponse
    {
        $order->loadMissing([
            'customer',
            'payments.paymentGateway',
            'payments.medias',
            'orderItems.subscriptionProduct.module',
            'orderItems.subscriptionProduct.planEntitlements.product',
            'orderItems.objectable' => function ($morphTo): void {
                $morphTo->morphWith([
                    SubscriptionPlan::class => ['entitlements.product'],
                ]);
            },
        ]);

        // i want to add success and data in response
        return response()->json([
            'success' => true,
            'message' => 'Order retrieved successfully.',
            'data' => new OrderResource($order),
        ]);
    }
}
