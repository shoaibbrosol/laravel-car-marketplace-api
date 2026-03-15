<?php

namespace App\Services\PaymentServices;

use App\Classes\ApiResponse;
use App\Classes\JazzCash;
use App\Models\AuctionSheetDetail;
use App\Http\Resources\ClientResources\GetOrderResource;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\Post;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\SubscriptionProduct;
use App\Services\SubscriptionPlanProvisioner;
use App\Traits\OrderTrait;
use Exception;

class JazzCashService
{
    use OrderTrait;


    protected $jazzCash;
    protected $paymentGateway;

    public function storeOrder($request)
    {
        $this->paymentGateway = PaymentGateway::with('bank')->where('slug', 'jazz-cash')->first();

        if (!$this->paymentGateway) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment gateway not found',
            ], 400);
        }

        // Initialize JazzCash with PaymentGateway
        $this->jazzCash = new JazzCash($this->paymentGateway);

        $order =  $this->create($request->all(), $this->paymentGateway);
        if ($order) {
            $response = $this->jazzCash->sendTransaction($request, $order);
            if ($response && isset($response->pp_TxnRefNo) && isset($response->pp_MobileNumber)) {
                // Update the payment record with transaction details
                $payment = $order->payments()->latest()->first();
                if ($payment) {
                    $payment->update([
                        'transaction_number' => $response->pp_TxnRefNo,
                        'success_response' => json_encode($response)
                    ]);
                }
            }
            if (isset($response->pp_ResponseCode) && $response->pp_ResponseCode == '000') {
                return $this->successOrder($order, $response);
            }
            return $this->failedOrder($order, $response);
        }
        return response()->json([
            'status' => 'error',
            'message' => 'Something Went Wrong! Your order is not placed. Please Checkout again.',
        ], 400);
    }

    public function successOrder($order, $response)
    {

        if ($order) {
            if (isset($response->pp_ResponseCode) && $response->pp_ResponseCode == '000' && isset($response->pp_TxnRefNo)) {
                $captureResponse = $this->jazzCash->capturePayment($response->pp_TxnRefNo);
                if (isset($captureResponse->pp_ResponseCode) && $captureResponse->pp_ResponseCode == '000') {
                    // Update payment with success details
                    $payment = $order->payments()->latest()->first();
                    if ($payment) {
                        $payment->update([
                            'transaction_number' => $response->pp_TxnRefNo,
                            'status' => 'paid',
                            'success_response' => json_encode([
                                'payment_response' => $response,
                                'capture_response' => $captureResponse
                            ])
                        ]);
                        // Update order status
                        $order->update(['status' => 'completed']);

                        // Eager-load order items with their objectable models
                        $order->load(['orderItems.objectable', 'payments.paymentGateway']);

                        return response()->json([
                            'status' => 'success',
                            'message' => 'Payment processed successfully',
                            'data' => $order,
                        ], 200);
                    }
                }
            }
            $message = isset($response->pp_ResponseMessage) ? $response->pp_ResponseMessage : 'Payment processing failed';
            return $this->failedOrder($order, $message);
        }
        return response()->json([
            'status' => 'error',
            'message' => 'Order not placed against order number{' . $order->order_number . '}',
        ], 400);
    }

    public function failedOrder($order, $response)
    {
        if ($order) {
            // Handle both string message and response object
            if (is_string($response)) {
                $message = $response;
            } else {
                $message = (isset($response->pp_ResponseMessage) && $response->pp_ResponseMessage != "")
                    ? $response->pp_ResponseMessage
                    : 'Payment Failed at JazzCash payment gateway. Some error occurred.';
            }

            // Update payment status to failed
            $payment = $order->payments()->latest()->first();
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'failed_response' => is_string($response) ? $response : json_encode($response)
                ]);
            }

            // Update order status
            $order->update(['payment_status' => 'failed']);

            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], 400);
        }
        return response()->json([
            'status' => 'error',
            'message' => 'Something Went Wrong! Your order is not placed. Please Checkout again.',
        ], 500);
    }

    private function createPlanOrder($request)
    {
        $planId = (int) ($request->input('plan_id') ?? 0);
        $plan = SubscriptionPlan::query()->findOrFail($planId);

        $items = (array) ($request->input('items') ?? []);

        $discount = (float) ($request->input('discount') ?? 0);
        $subTotal = (float) $plan->total_order_price;
        $processingFee = (float) ($this->paymentGateway->bank->processing_fee ?? 0);
        $totalAmount = ($subTotal - $discount) * (1 + $processingFee / 100);

        $order = Order::query()->create([
            'customer_id' => (int) auth()->id(),
            'order_number' => $this->generateOrderNumber(),
            'quantity' => 1,
            'sub_total' => $subTotal,
            'processing_fee' => $processingFee,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'subscription_product_id' => null,
            'objectable_id' => $plan->id,
            'objectable_type' => SubscriptionPlan::class,
            'quantity' => 1,
            'price' => $subTotal,
            'sub_total' => $subTotal,
            'discount' => $discount,
            'total_amount' => $subTotal - $discount,
        ]);

        foreach ($items as $itemData) {
            $product = SubscriptionProduct::query()
                ->where('slug', (string) ($itemData['item_slug'] ?? ''))
                ->first();

            if (! $product) {
                throw new Exception('Invalid item_slug');
            }

            $objectableType = (string) ($product->objectable_type ?? '');
            if (in_array($product->slug, ['normal_ads', 'feature_ads'], true)) {
                $objectableType = Post::class;
            }

            if ('auction' === $product->slug && '' === $objectableType) {
                $objectableType = AuctionSheetDetail::class;
            }

            if ('' === $objectableType || ! class_exists($objectableType)) {
                throw new Exception('Invalid objectable_type');
            }

            $objectableId = (int) ($itemData['objectable_id'] ?? 0);
            if ($objectableId <= 0) {
                throw new Exception('objectable_id is required');
            }

            if (! $objectableType::query()->whereKey($objectableId)->exists()) {
                throw new Exception('Invalid objectable_id');
            }

            $quantity = max(1, (int) ($itemData['quantity'] ?? 1));

            OrderItem::query()->create([
                'order_id' => $order->id,
                'subscription_product_id' => $product->id,
                'objectable_id' => $objectableId,
                'objectable_type' => $objectableType,
                'quantity' => $quantity,
                'price' => 0,
                'sub_total' => 0,
                'discount' => 0,
                'total_amount' => 0,
                'meta_data' => [
                    'subscription_product' => $product->toArray(),
                    'objectable' => [
                        'id' => $objectableId,
                        'type' => $objectableType,
                    ],
                ],
            ]);
        }

        $order->payments()->create([
            'amount' => $totalAmount,
            'status' => 'pending',
            'transaction_number' => null,
            'payment_gateway_id' => $this->paymentGateway->id,
            'order_id' => $order->id,
        ]);

        return $order;
    }

    private function provisionPlanSubscriptionsIfApplicable(Order $order): void
    {
        $order->loadMissing(['orderItems']);

        $planItem = $order->orderItems
            ->firstWhere('objectable_type', SubscriptionPlan::class);

        if (! $planItem) {
            return;
        }

        $planId = (int) $planItem->objectable_id;

        $alreadyProvisioned = Subscription::query()
            ->where('order_id', $order->id)
            ->exists();

        if (! $alreadyProvisioned) {
            $plan = SubscriptionPlan::query()->findOrFail($planId);
            $this->subscriptionProvisioner->schedulePlanSubscriptions((int) $order->customer_id, $plan, (int) $order->id);
        }

        $this->subscriptionProvisioner->activatePlanSubscriptionsIfApplicable($order);
    }
}
