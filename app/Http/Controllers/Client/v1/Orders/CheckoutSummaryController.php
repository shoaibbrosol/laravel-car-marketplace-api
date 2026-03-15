<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Orders;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\v1\Orders\CheckoutSummaryRequest;
use App\Models\PaymentGateway;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Symfony\Component\HttpFoundation\JsonResponse;

final class CheckoutSummaryController extends Controller
{
    public function __invoke(CheckoutSummaryRequest $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $plan = SubscriptionPlan::query()->findOrFail((int) $request->validated('plan_id'));

        $paymentMethod = (string) ($request->validated('payment_method') ?? 'dbt');
        $paymentGateway = PaymentGateway::query()->with('bank')->where('slug', $paymentMethod)->firstOrFail();

        $discount = (float) ($request->validated('discount') ?? 0);
        $subTotal = (float) $plan->total_order_price;
        $processingFee = (float) ($paymentGateway->bank->processing_fee ?? 0);
        $totalAmount = ($subTotal - $discount) * (1 + $processingFee / 100);

        $pendingDifferentPlanSubscriptions = Subscription::query()
            ->where('user_id', $userId)
            ->where('status', Subscription::STATUS_PENDING)
            ->where('plan_id', '!=', (int) $plan->id)
            ->with(['order.payments'])
            ->get();

        $settledAmount = (float) $pendingDifferentPlanSubscriptions
            ->sum(fn(Subscription $s) => (float) ($s->price ?? 0));

        $payableAmount = max(0.0, $totalAmount - $settledAmount);

        $settledOrders = $pendingDifferentPlanSubscriptions
            ->map(static function (Subscription $subscription): array {
                $order = $subscription->order;

                return [
                    'subscription' => $subscription->toArray(),
                    'order' => $order ? $order->toArray() : null,
                    'payments' => $order ? $order->payments->toArray() : [],
                ];
            })
            ->values()
            ->all();

        return new JsonResponse([
            'success' => true,
            'message' => 'Checkout summary retrieved successfully.',
            'data' => [
                'plan' => $plan,
                'payment_gateway' => $paymentGateway,
                'sub_total' => $subTotal,
                'discount' => $discount,
                'processing_fee' => $processingFee,
                'total_amount' => $totalAmount,
                'settled_amount' => $settledAmount,
                'payable_amount' => $payableAmount,
                'settled_orders' => $settledOrders,
            ],
        ]);
    }
}
