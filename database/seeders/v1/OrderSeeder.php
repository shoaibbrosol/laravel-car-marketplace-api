<?php

namespace Database\Seeders\v1;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentGateway;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first();
        if (!$user) {
            return;
        }

        $now = now();

        $products = SubscriptionProduct::query()
            ->whereIn('code', ['feature_ads', 'normal_ads', 'auction', 'inspection'])
            ->get();

        $paymentGatewayId = PaymentGateway::query()->value('id');
        if (! $paymentGatewayId) {
            return;
        }

        foreach ($products as $product) {
            $orderNumber = 'ORD-' . strtoupper(Str::random(10));

            $order = Order::query()->create([
                'customer_id' => $user->id,
                'order_number' => $orderNumber,
                'quantity' => 1,
                'sub_total' => (float) $product->price,
                'processing_fee' => 0.0,
                'discount' => 0.0,
                'total_amount' => (float) $product->price,
                'status' => 'completed',
            ]);

            $order->payments()->create([
                'order_id' => $order->id,
                'payment_gateway_id' => $paymentGatewayId,
                'transaction_number' => null,
                'status' => 'paid',
                'amount' => (float) $product->price,
            ]);

            OrderItem::query()->create([
                'order_id' => $order->id,
                'subscription_product_id' => $product->id,
                'objectable_type' => SubscriptionProduct::class,
                'objectable_id' => $product->id,
                'quantity' => 1,
                'price' => (float) $product->price,
                'sub_total' => (float) $product->price,
                'discount' => 0.0,
                'total_amount' => (float) $product->price,
            ]);
        }

        $plans = SubscriptionPlan::query()->whereIn('code', ['starter_plan', 'pro_plan', 'business_plan'])->get();

        foreach ($plans as $plan) {
            $orderNumber = 'PLAN-' . strtoupper(Str::random(10));

            $order = Order::query()->create([
                'customer_id' => $user->id,
                'order_number' => $orderNumber,
                'quantity' => 1,
                'sub_total' => (float) $plan->price_per_cycle,
                'processing_fee' => 0.0,
                'discount' => (float) ($plan->discount ?? 0),
                'total_amount' => (float) ($plan->price_per_cycle - ($plan->discount ?? 0)),
                'status' => 'completed',
            ]);

            $order->payments()->create([
                'order_id' => $order->id,
                'payment_gateway_id' => $paymentGatewayId,
                'transaction_number' => null,
                'status' => 'paid',
                'amount' => (float) ($plan->price_per_cycle - ($plan->discount ?? 0)),
            ]);

            $planProducts = $plan->entitlements()->with('product')->get();

            foreach ($planProducts as $entitlement) {
                if (!$entitlement->product) {
                    continue;
                }

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'subscription_product_id' => $entitlement->product->id,
                    'objectable_type' => SubscriptionPlan::class,
                    'objectable_id' => $plan->id,
                    'quantity' => 1,
                    'price' => (float) $entitlement->product->price,
                    'sub_total' => (float) $entitlement->product->price,
                    'discount' => 0.0,
                    'total_amount' => (float) $entitlement->product->price,
                ]);
            }

            if ($planProducts->isEmpty()) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'subscription_product_id' => null,
                    'objectable_type' => SubscriptionPlan::class,
                    'objectable_id' => $plan->id,
                    'quantity' => 1,
                    'price' => (float) $plan->price_per_cycle,
                    'sub_total' => (float) $plan->price_per_cycle,
                    'discount' => (float) ($plan->discount ?? 0),
                    'total_amount' => (float) ($plan->price_per_cycle - ($plan->discount ?? 0)),
                ]);
            }
        }

        Order::query()->whereNotNull('id')->where('created_at', null)->update(['created_at' => $now, 'updated_at' => $now]);
    }
}
