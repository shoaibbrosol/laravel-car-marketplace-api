<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Orders;

use App\Actions\Client\v1\Subscriptions\ConsumeSubscriptionEntitlementAction;
use App\Http\Payloads\Client\v1\Subscriptions\ConsumeSubscriptionEntitlementPayload;
use App\Models\Order;
use App\Models\Post;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionProduct;
use App\Models\User;
use App\Services\SubscriptionPlanProvisioner;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

final readonly class UpdatePaymentStatusAction
{
    public function __construct(
        private SubscriptionPlanProvisioner $subscriptionProvisioner,
        private ConsumeSubscriptionEntitlementAction $consumeSubscriptionEntitlement,
    ) {}

    public function handle(int $orderId, ?string $status = null, ?string $paymentStatus = null): Order
    {

        $order = Order::query()
            ->with(['payments', 'orderItems'])
            ->whereKey($orderId)
            ->firstOrFail();

        return DB::transaction(function () use ($order, $status): Order {
            $payment = $order->payments()->latest('id')->first();
            $previousPaymentStatus = (string) ($payment?->status ?? 'pending');
            if ($payment) {
                $payment->update([
                    'status' => $status,
                ]);

                activity()
                    ->performedOn($payment)
                    ->causedBy(auth()->user())
                    ->useLog('payment_status_changed')
                    ->withProperties([
                        'method' => 'admin_update_order_payment_status',
                        'old_status' => $previousPaymentStatus,
                        'new_status' => $status,
                        'order_id' => $order->id,
                    ])
                    ->log("Payment status changed for order_id={$order->id} from {$previousPaymentStatus} to {$status}");
            }

            $orderStatus = $order->status;
            if ('paid' === $status) {
                $orderStatus = 'completed';
            }

            $order->update([
                'status' => $orderStatus,
            ]);
            if ('paid' === $status) {

                $this->provisionAndActivatePlanSubscriptionsIfApplicable(
                    order: $order,
                    previousPaymentStatus: $previousPaymentStatus,
                );

                $this->consumeEntitlementsForPlanOrderItemsIfApplicable(
                    order: $order,
                    previousPaymentStatus: $previousPaymentStatus,
                );

                $this->applyPostDurationsIfApplicable(
                    order: $order,
                    previousPaymentStatus: $previousPaymentStatus,
                );

                $this->markSellerTypeDealerForPlanBuyerIfApplicable(
                    order: $order,
                    previousPaymentStatus: $previousPaymentStatus,
                );
            }

            return $order->fresh(['payments', 'orderItems']);
        });
    }

    private function provisionAndActivatePlanSubscriptionsIfApplicable(Order $order, string $previousPaymentStatus): void
    {
        $planItem = $order->orderItems
            ->firstWhere('objectable_type', SubscriptionPlan::class);

        if ( ! $planItem) {
            return;
        }

        $planId = (int) $planItem->objectable_id;

        $alreadyProvisioned = Subscription::query()
            ->where('order_id', $order->id)
            ->exists();

        if ( ! $alreadyProvisioned) {
            $plan = SubscriptionPlan::query()->findOrFail($planId);
            $this->subscriptionProvisioner->schedulePlanSubscriptions((int) $order->customer_id, $plan, (int) $order->id);
        }

        $this->subscriptionProvisioner->activatePlanSubscriptionsIfApplicable($order);
    }

    private function markSellerTypeDealerForPlanBuyerIfApplicable(Order $order, string $previousPaymentStatus): void
    {
        if ('paid' === $previousPaymentStatus) {
            return;
        }

        $hasPlanItem = $order->orderItems
            ->contains('objectable_type', SubscriptionPlan::class);
        if ( ! $hasPlanItem) {
            return;
        }

        $userId = (int) ($order->customer_id ?? 0);
        if ($userId <= 0) {
            return;
        }

        User::query()
            ->whereKey($userId)
            ->update(['seller_type' => 'dealer']);
    }

    private function applyPostDurationsIfApplicable(Order $order, string $previousPaymentStatus): void
    {
        if ('paid' === $previousPaymentStatus) {
            return;
        }

        $hasPlanItem = $order->orderItems
            ->contains('objectable_type', SubscriptionPlan::class);
        if ($hasPlanItem) {
            return;
        }

        $order->loadMissing(['orderItems.subscriptionProduct']);

        $postItemGroups = [];

        foreach ($order->orderItems as $orderItem) {
            $product = $orderItem->subscriptionProduct;
            if ( ! $product instanceof SubscriptionProduct) {
                continue;
            }

            if ( ! in_array($product->slug, ['normal_ads', 'feature_ads'], true)) {
                continue;
            }

            if (Post::class !== $orderItem->objectable_type) {
                continue;
            }

            $postId = (int) ($orderItem->objectable_id ?? 0);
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
            $post = Post::query()->lockForUpdate()->whereKey($postId)->first();
            if ( ! $post) {
                continue;
            }

            $now = Carbon::now();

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
                if (in_array((string) $post->status, ['pending', 'non_active'], true)) {
                    $post->status = 'active';
                }
            }

            if ($group['has_feature_ads'] && $featureDuration > 0) {
                $post->feature_expiry_date = $featureBase->copy()->addDays($featureDuration);
                if (in_array((string) $post->status, ['pending', 'non_active'], true)) {
                    $post->status = 'active';
                }
            }

            $post->save();
        }
    }

    private function consumeEntitlementsForPlanOrderItemsIfApplicable(Order $order, string $previousPaymentStatus): void
    {
        if ('paid' === $previousPaymentStatus) {
            return;
        }

        $order->loadMissing(['orderItems.subscriptionProduct']);

        $hasPlanItem = $order->orderItems
            ->contains('objectable_type', SubscriptionPlan::class);
        if ( ! $hasPlanItem) {
            return;
        }

        foreach ($order->orderItems as $orderItem) {
            $product = $orderItem->subscriptionProduct;
            if ( ! $product instanceof SubscriptionProduct) {
                continue;
            }

            if ( ! in_array($product->slug, ['auction', 'normal_ads', 'feature_ads'], true)) {
                continue;
            }

            $objectableId = (int) ($orderItem->objectable_id ?? 0);
            if ($objectableId <= 0) {
                continue;
            }

            try {
                $this->consumeSubscriptionEntitlement->handle(
                    userId: (int) $order->customer_id,
                    payload: new ConsumeSubscriptionEntitlementPayload(
                        productSlug: (string) $product->slug,
                        quantity: (int) ($orderItem->quantity ?? 1),
                        objectableId: $objectableId,
                    ),
                );
            } catch (HttpException $e) {
                throw new HttpException(
                    $e->getStatusCode(),
                    "Failed to consume entitlement for item '{$product->slug}' (objectable_id={$objectableId}): {$e->getMessage()}",
                    $e,
                    $e->getHeaders(),
                );
            }
        }
    }
}
