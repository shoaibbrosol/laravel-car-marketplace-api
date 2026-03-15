<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Subscriptions;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Client\v1\Subscriptions\ConsumeSubscriptionEntitlementPayload;
use App\Models\AuctionSheetDetail;
use App\Models\Post;
use App\Models\Subscription;
use App\Models\SubscriptionEntitlement;
use App\Models\SubscriptionEntitlementUsageHistory;
use App\Models\SubscriptionProduct;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class ConsumeSubscriptionEntitlementAction
{
    public function handle(int $userId, ConsumeSubscriptionEntitlementPayload $payload): Subscription
    {

        return DB::transaction(function () use ($userId, $payload) {
            $now = now();

            $activeSubscriptions = Subscription::query()
                ->where('user_id', $userId)
                ->where('status', Subscription::STATUS_ACTIVE)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>', $now)
                ->orderBy('end_date', 'asc')
                ->lockForUpdate()
                ->get();

            if ($activeSubscriptions->isEmpty()) {
                throw new HttpException(422, 'No active subscription found');
            }

            $productId = SubscriptionProduct::query()
                ->where('slug', $payload->productSlug)
                ->value('id');

            if ( ! $productId) {
                throw new HttpException(422, 'Invalid product');
            }

            $subscriptionIds = $activeSubscriptions->pluck('id')->all();

            $entitlements = SubscriptionEntitlement::query()
                ->whereIn('subscription_id', $subscriptionIds)
                ->where('product_id', $productId)
                ->with('subscription:id,end_date')
                ->lockForUpdate()
                ->get()
                ->sortBy(fn(SubscriptionEntitlement $ent) => $ent->subscription?->end_date);

            if ($entitlements->isEmpty()) {
                $availableSlugs = SubscriptionEntitlement::query()
                    ->whereIn('subscription_id', $subscriptionIds)
                    ->with('product:id,slug')
                    ->get()
                    ->map(fn(SubscriptionEntitlement $ent) => (string) ($ent->product?->slug ?? ''))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $suffix = [] !== $availableSlugs
                    ? (' Available: ' . implode(', ', $availableSlugs))
                    : ' No entitlements are configured for this subscription.';

                throw new HttpException(422, 'No entitlement found for this product.' . $suffix);
            }
            $totalRemaining = (int) $entitlements->sum('remaining_quantity');
            if ($totalRemaining < $payload->quantity) {
                throw new HttpException(422, 'Insufficient remaining quantity');
            }

            $quantityToConsume = (int) $payload->quantity;
            $expiringUnitDays = (int) ($entitlements->first()?->product?->duration ?? 0);
            $usedEntitlementId = null;

            foreach ($entitlements as $entitlement) {
                if ($quantityToConsume <= 0) {
                    break;
                }

                $available = (int) ($entitlement->remaining_quantity ?? 0);
                if ($available <= 0) {
                    continue;
                }

                $consumeNow = min($available, $quantityToConsume);

                $usedAfter = (int) ($entitlement->used_quantity ?? 0) + $consumeNow;
                $remainingAfter = (int) ($entitlement->remaining_quantity ?? 0) - $consumeNow;

                $entitlement->update([
                    'used_quantity' => $usedAfter,
                    'remaining_quantity' => $remainingAfter,
                ]);

                $objectableType = null;
                if (in_array($payload->productSlug, ['normal_ads', 'feature_ads'], true)) {
                    $objectableType = Post::class;
                }
                if ('auction' === $payload->productSlug) {
                    $objectableType = AuctionSheetDetail::class;
                }

                SubscriptionEntitlementUsageHistory::query()->create([
                    'user_id' => $userId,
                    'subscription_id' => (int) $entitlement->subscription_id,
                    'subscription_entitlement_id' => (int) $entitlement->id,
                    'product_id' => (int) $entitlement->product_id,
                    'product_slug' => (string) $payload->productSlug,
                    'quantity' => (int) $consumeNow,
                    'used_quantity_after' => $usedAfter,
                    'remaining_quantity_after' => $remainingAfter,
                    'objectable_id' => $payload->objectableId,
                    'objectable_type' => $objectableType,
                    'meta' => [
                        'requested_quantity' => (int) $payload->quantity,
                    ],
                ]);

                if ( ! $usedEntitlementId) {
                    $usedEntitlementId = $entitlement->id;
                }

                $quantityToConsume -= $consumeNow;
            }

            $this->maybeApplyToPost(
                productSlug: $payload->productSlug,
                objectableId: $payload->objectableId,
                expiringUnitDays: $expiringUnitDays,
                subscriptionEntitlementId: $usedEntitlementId,
            );

            $this->maybeApplyToAuctionSheetDetail(
                productSlug: $payload->productSlug,
                objectableId: $payload->objectableId,
                userId: $userId,
            );

            $subscription = Subscription::query()
                ->whereIn('id', $subscriptionIds)
                ->latest('id')
                ->first();

            return $subscription->fresh(['plan', 'entitlements', 'entitlements.product']);
        });
    }

    private function maybeApplyToPost(string $productSlug, ?int $objectableId, int $expiringUnitDays, ?int $subscriptionEntitlementId): void
    {
        if ( ! in_array($productSlug, ['normal_ads', 'feature_ads'], true)) {
            return;
        }

        if ( ! $objectableId) {
            throw new HttpException(422, 'objectable_id is required for this product');
        }

        if ($expiringUnitDays <= 0) {
            throw new HttpException(422, 'Subscription entitlement expiring_unit is not configured');
        }

        $post = Post::query()->lockForUpdate()->find($objectableId);
        if ( ! $post) {
            throw new HttpException(422, 'Invalid objectable_id');
        }

        $now = Carbon::now();
        $baseExpiry = $post->post_expiry_date instanceof Carbon ? $post->post_expiry_date : null;
        $base = $baseExpiry && $baseExpiry->isFuture() ? $baseExpiry : $now;

        if ('normal_ads' === $productSlug) {
            $post->post_expiry_date = $base->copy()->addDays($expiringUnitDays);
            $post->subscription_entitlement_id = $subscriptionEntitlementId;
            $post->status = 'active';
            $post->ad_type = 'normal';
            $post->save();
            return;
        }

        $normalDuration = SubscriptionProduct::query()->where('slug', 'normal_ads')->value('duration');
        $featureBaseExpiry = $post->feature_expiry_date instanceof Carbon ? $post->feature_expiry_date : null;
        $featureBase = $featureBaseExpiry && $featureBaseExpiry->isFuture() ? $featureBaseExpiry : $now;
        $post->feature_expiry_date = $featureBase->copy()->addDays($expiringUnitDays);
        $post->post_expiry_date = $post->feature_expiry_date->copy()->addDays((int) $normalDuration);
        $post->subscription_entitlement_id = $subscriptionEntitlementId;
        $post->status = 'active';
        $post->ad_type = 'featured';
        $post->save();
    }

    private function maybeApplyToAuctionSheetDetail(string $productSlug, ?int $objectableId, int $userId): void
    {
        if ('auction' !== $productSlug) {
            return;
        }

        if ( ! $objectableId) {
            throw new HttpException(422, 'objectable_id is required for this product');
        }

        $detail = AuctionSheetDetail::query()
            ->where('user_id', $userId)
            ->lockForUpdate()
            ->find($objectableId);

        if ( ! $detail) {
            throw new HttpException(422, 'Invalid objectable_id');
        }

        $detail->is_quota = 1;
        $detail->status = PaymentMethods::payment_status['COMPLETED'];
        $detail->save();
    }
}
