<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Orders;

use App\Actions\Admin\v1\Orders\UpdatePaymentStatusAction;
use App\Models\AuctionSheetDetail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentGateway;
use App\Models\PlanEntitlement;
use App\Models\Post;
use App\Models\Subscription;
use App\Models\SubscriptionEntitlement;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionProduct;
use App\Events\Marketing\AdSubmitted;
use App\Events\Marketing\FeatureAdSubmitted;
use App\Traits\OrderTrait;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class PlaceOrderAction
{
    use OrderTrait;

    public function handle(int $userId, array $payload)
    {
        return DB::transaction(function () use ($userId, $payload) {
            $paymentMethod = (string) ($payload['payment_method'] ?? 'dbt');
            $paymentGateway = PaymentGateway::with('bank')->where('slug', $paymentMethod)->firstOrFail();
            $type = (string) ($payload['type'] ?? 'product');

            if ('plan' === $type) {
                return $this->placePlanOrder($userId, $payload, $paymentGateway);
            }

            $items = $payload['items'] ?? [];
            $discount = (float) ($payload['discount'] ?? 0);

            $this->assertOrderItemObjectablesExist($items);

            $normalizedItems = array_map(static function (array $item) {
                if (in_array(($item['item_slug'] ?? null), ['normal_ads', 'feature_ads'], true)) {
                    $item['objectable_type'] = Post::class;
                }

                return $item;
            }, $items);

            [$subTotal] = $this->calculateItemsTotals($normalizedItems);
            if ('free' === $paymentMethod && $subTotal > 0.0) {
                throw new Exception("The 'free' payment method is only available when subtotal is 0");
            }

            $order = $this->create([
                'items' => $normalizedItems,
                'discount' => $discount,
                'transaction_number' => $payload['transaction_number'] ?? null,
                'images' => $payload['images'] ?? null,
            ], $paymentGateway);

            if ('free' === $paymentMethod) {
                app(UpdatePaymentStatusAction::class)->handle(
                    orderId: (int) $order->id,
                    status: 'paid',
                );
            }

            return $order->load(['orderItems', 'payments.paymentGateway']);
        });
    }

    private function placePlanOrder(int $userId, array $payload, PaymentGateway $paymentGateway): Order
    {
        $planId = (int) ($payload['plan_id'] ?? 0);
        $plan = SubscriptionPlan::query()->findOrFail($planId);

        $plan->loadMissing(['entitlements.product']);

        $items = $payload['items'] ?? [];
        if ([] !== $items) {
            $this->assertOrderItemObjectablesExist($items);
        }

        $pendingDifferentPlanSubscriptions = Subscription::query()
            ->where('user_id', $userId)
            ->where('status', Subscription::STATUS_PENDING)
            ->where('plan_id', '!=', (int) $plan->id)
            ->with(['order.payments'])
            ->lockForUpdate()
            ->get();

        $settledAmount = (float) $pendingDifferentPlanSubscriptions
            ->sum(fn(Subscription $s) => (float) ($s->price ?? 0));

        $settledOrderDump = $pendingDifferentPlanSubscriptions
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

        $discount = (float) ($payload['discount'] ?? 0);
        $subTotal = (float) $plan->total_order_price;

        $paymentMethod = (string) ($payload['payment_method'] ?? 'dbt');
        if ('free' === $paymentMethod && $subTotal > 0.0) {
            throw new Exception("The 'free' payment method is only available when subtotal is 0");
        }

        $processingFee = (float) ($paymentGateway->bank->processing_fee ?? 0);
        $totalAmount = ($subTotal - $discount) * (1 + $processingFee / 100);

        $payableAmount = max(0.0, $totalAmount - $settledAmount);

        $order = Order::query()->create([
            'customer_id' => $userId,
            'order_number' => $this->generateOrderNumber(),
            'quantity' => 1,
            'sub_total' => $subTotal,
            'processing_fee' => $processingFee,
            'discount' => $discount,
            'total_amount' => $payableAmount,
            'settled_amount' => $settledAmount,
            'settled_order' => $settledOrderDump,
            'status' => 'pending',
        ]);

        $metaData = [
            'plan' => $plan->toArray(),
            'plan_entitlements' => $plan->entitlements
                ->map(static fn(PlanEntitlement $entitlement): array => [
                    ...$entitlement->toArray(),
                    'subscription_product' => $entitlement->product?->toArray(),
                ])
                ->values()
                ->all(),
        ];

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
            'meta_data' => $metaData,
        ]);

        foreach ($items as $itemData) {
            $product = SubscriptionProduct::query()
                ->where('slug', (string) ($itemData['item_slug'] ?? ''))
                ->first();

            if ( ! $product) {
                continue;
            }

            $objectableType = (string) ($product->objectable_type ?? '');
            if (in_array($product->slug, ['normal_ads', 'feature_ads'], true)) {
                $objectableType = Post::class;
            }

            if ('auction' === $product->slug && '' === $objectableType) {
                $objectableType = AuctionSheetDetail::class;
            }

            $objectableId = (int) ($itemData['objectable_id'] ?? 0);
            if ('' === $objectableType || $objectableId <= 0) {
                continue;
            }

            $quantity = (int) ($itemData['quantity'] ?? 1);
            $quantity = max(1, $quantity);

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
            'amount' => $payableAmount,
            'status' => 'pending',
            'transaction_number' => null,
            'payment_gateway_id' => $paymentGateway->id,
            'order_id' => $order->id,
        ]);

        if ($payableAmount <= 0.0) {
            app(UpdatePaymentStatusAction::class)->handle(
                orderId: (int) $order->id,
                status: 'paid',
            );

            return $order->fresh(['orderItems', 'payments.paymentGateway']);
        }

        //add event dispatch here for marketing for ad submitted when plan order is placed
        $user = \App\Models\User::query()->find($userId);
        if ($user) {
            // Get the post/ad details if available from order items
            $postId = null;
            $isFeatureAd = false;

            foreach ($items as $itemData) {
                $itemSlug = $itemData['item_slug'] ?? null;

                if (in_array($itemSlug, ['normal_ads', 'feature_ads'], true)) {
                    $postId = (int) ($itemData['objectable_id'] ?? 0);
                    $isFeatureAd = 'feature_ads' === $itemSlug;
                    break;
                }
            }

            try {

            if (\request()?->route()?->getPrefix() === 'mobile') {

                if ($postId) {
                    $post = Post::query()->find($postId);
                    if ($post) {
                        AdSubmitted::dispatch(
                            $user->name,
                            $user->email,
                            $post->id,
                            $post->title ?? 'Ad',
                            $post->model ?? 'N/A',
                            (float) ($post->price ?? 0),
                            (int) ($post->year ?? 0),
                            'ad_submitted_success'
                        );

                        if ($isFeatureAd) {
                            FeatureAdSubmitted::dispatch(
                                $user->name,
                                $user->email,
                                $post->id,
                                $post->title ?? 'Ad',
                                $post->model ?? 'N/A',
                                (float) ($post->price ?? 0),
                                (int) ($post->year ?? 0),
                                'feature_ad_submitted'
                            );
                        }
                    }
                }

            }

            } catch (Exception $e) {
                // Log the error but don't fail the order placement
                Log::error("Failed to apply post durations: " . $e->getMessage());
            }
            
        }

        return $order->load(['orderItems', 'payments.paymentGateway']);
    }

    private function schedulePlanSubscriptions(int $userId, SubscriptionPlan $plan): void
    {
        $now = now();

        $activePlanIds = Subscription::query()
            ->where('user_id', $userId)
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>', $now)
            ->pluck('plan_id')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        $active = Subscription::query()
            ->where('user_id', $userId)
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>', $now)
            ->latest('id')
            ->first();

        $isSamePlanRepurchase = 1 === $activePlanIds->count()
            && $activePlanIds->first() === (int) $plan->id;

        if ( ! $isSamePlanRepurchase) {
            // Different plan purchase/upgrade: keep current active as-is, cancel all upcoming subscriptions.
            Subscription::query()
                ->where('user_id', $userId)
                ->where('status', Subscription::STATUS_PENDING)
                ->update(['status' => Subscription::STATUS_CANCELLED]);
        }

        $cycleDays = (int) ($plan->billing_cycle_days ?? 30);
        $cycles = max(1, (int) ($plan->number_of_cycle ?? 1));
        $perCyclePrice = (float) ($plan->total_price ?? 0);

        $planEntitlements = PlanEntitlement::query()->where('plan_id', $plan->id)->get();

        $anchor = $now;
        $firstStatus = Subscription::STATUS_PENDING;

        if ($isSamePlanRepurchase) {
            $lastQueued = Subscription::query()
                ->where('user_id', $userId)
                ->where('plan_id', $plan->id)
                ->whereIn('status', [Subscription::STATUS_ACTIVE, Subscription::STATUS_PENDING])
                ->orderBy('end_date', 'desc')
                ->first();

            $anchor = $lastQueued?->end_date?->copy() ?? $now;
        }

        for ($i = 0; $i < $cycles; $i++) {
            $startDate = $anchor->copy()->addDays($cycleDays * $i);
            $endDate = $startDate->copy()->addDays($cycleDays);

            $subscription = Subscription::query()->create([
                'user_id' => $userId,
                'plan_id' => $plan->id,
                'price' => $perCyclePrice,
                'tag_line' => $plan->tag_line,
                'description' => $plan->description,
                'status' => 0 === $i ? $firstStatus : Subscription::STATUS_PENDING,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

            foreach ($planEntitlements as $entitlement) {
                SubscriptionEntitlement::query()->create([
                    'subscription_id' => $subscription->id,
                    'product_id' => $entitlement->product_id,
                    'expiring_unit' => $entitlement->monthly_unit,
                    'used_quantity' => 0,
                    'remaining_quantity' => $entitlement->monthly_unit,
                ]);
            }
        }
    }

    private function assertOrderItemObjectablesExist(array $items): void
    {
        foreach ($items as $itemData) {
            $product = SubscriptionProduct::query()
                ->where('slug', (string) ($itemData['item_slug'] ?? ''))
                ->firstOrFail();

            $objectableType = (string) ($product->objectable_type ?? '');
            if (in_array($product->slug, ['normal_ads', 'feature_ads'], true)) {
                $objectableType = Post::class;
            }

            if ('' === $objectableType || ! class_exists($objectableType)) {
                throw new Exception("Invalid objectable_type for item '{$product->slug}'");
            }

            $objectableId = (int) ($itemData['objectable_id'] ?? 0);
            if ($objectableId <= 0) {
                throw new Exception('objectable_id is required');
            }

            if ( ! $objectableType::query()->whereKey($objectableId)->exists()) {
                throw new Exception("Invalid objectable_id: {$objectableId}");
            }
        }
    }

    private function applyPostDurations(array $items): void
    {
        $postItemGroups = [];

        foreach ($items as $itemData) {
            $product = SubscriptionProduct::query()
                ->where('slug', (string) ($itemData['item_slug'] ?? ''))
                ->first();

            if ( ! $product) {
                continue;
            }

            if ( ! in_array($product->slug, ['normal_ads', 'feature_ads'], true)) {
                continue;
            }

            $postId = (int) ($itemData['objectable_id'] ?? 0);
            if ($postId <= 0) {
                continue;
            }

            $postItemGroups[$postId] ??= [
                'has_normal_ads' => false,
                'has_feature_ads' => false,
                'normal_duration' => null,
                'feature_duration' => null,
            ];

            if ('normal_ads' === $product->slug) {
                $postItemGroups[$postId]['has_normal_ads'] = true;
                $postItemGroups[$postId]['normal_duration'] = (int) ($product->duration ?? 0);
            }

            if ('feature_ads' === $product->slug) {
                $postItemGroups[$postId]['has_feature_ads'] = true;
                $postItemGroups[$postId]['feature_duration'] = (int) ($product->duration ?? 0);

                $normal = SubscriptionProduct::query()->where('slug', 'normal_ads')->first();
                $postItemGroups[$postId]['normal_duration'] ??= (int) ($normal?->duration ?? 0);
            }
        }

        foreach ($postItemGroups as $postId => $group) {
            $post = Post::query()->whereKey($postId)->first();
            if ( ! $post) {
                continue;
            }

            $now = now();

            $postBase = $post->post_expiry_date && $post->post_expiry_date->greaterThan($now)
                ? $post->post_expiry_date
                : $now;

            $featureBase = $post->feature_expiry_date && $post->feature_expiry_date->greaterThan($now)
                ? $post->feature_expiry_date
                : $now;

            $normalDuration = (int) ($group['normal_duration'] ?? 0);
            $featureDuration = (int) ($group['feature_duration'] ?? 0);

            if ($group['has_normal_ads'] && $normalDuration <= 0) {
                throw new Exception('normal_ads duration is not configured');
            }

            if ($group['has_feature_ads'] && $featureDuration <= 0) {
                throw new Exception('feature_ads duration is not configured');
            }

            if ($group['has_feature_ads'] && $normalDuration <= 0) {
                throw new Exception('normal_ads duration is required when feature_ads is purchased');
            }

            $postExtensionDays = 0;
            if ($group['has_feature_ads']) {
                $postExtensionDays = $normalDuration + $featureDuration;
            } elseif ($group['has_normal_ads']) {
                $postExtensionDays = $normalDuration;
            }

            if ($postExtensionDays > 0) {
                $post->post_expiry_date = $postBase->copy()->addDays($postExtensionDays);
            }

            if ($group['has_feature_ads'] && $featureDuration > 0) {
                $post->feature_expiry_date = $featureBase->copy()->addDays($featureDuration);
            }

            $post->save();
        }
    }
}
