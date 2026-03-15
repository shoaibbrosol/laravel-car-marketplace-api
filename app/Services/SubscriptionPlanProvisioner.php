<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\PlanEntitlement;
use App\Models\Subscription;
use App\Models\SubscriptionEntitlement;
use App\Models\SubscriptionPlan;

final class SubscriptionPlanProvisioner
{
    /**
     * Cancel pending subscriptions for other plans when user purchases a different plan.
     *
     * @return \Illuminate\Support\Collection<int,Subscription>
     */
    public function cancelPendingSubscriptionsForDifferentPlan(int $userId, int $planId)
    {
        $cancelled = Subscription::query()
            ->where('user_id', $userId)
            ->where('status', Subscription::STATUS_PENDING)
            ->where('plan_id', '!=', $planId)
            ->get();

        if ($cancelled->isEmpty()) {
            return $cancelled;
        }

        Subscription::query()
            ->whereIn('id', $cancelled->pluck('id'))
            ->update(['status' => Subscription::STATUS_CANCELLED]);

        return $cancelled;
    }

    public function schedulePlanSubscriptions(int $userId, SubscriptionPlan $plan, ?int $orderId = null): void
    {
        $now = now();

        $active = Subscription::query()
            ->where('user_id', $userId)
            ->where('plan_id', (int) $plan->id)
            ->where('status', Subscription::STATUS_ACTIVE)
            ->latest('id')
            ->first();

        $isSamePlanRepurchase = (bool) $active;

        if ( ! $isSamePlanRepurchase) {
            $this->cancelPendingSubscriptionsForDifferentPlan($userId, (int) $plan->id);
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
                ->latest('id')
                ->first();

            $anchor = $lastQueued?->end_date?->copy() ?? $now;
            $firstStatus = $active ? Subscription::STATUS_PENDING : Subscription::STATUS_PENDING;
        }

        for ($i = 0; $i < $cycles; $i++) {
            $startDate = $anchor->copy()->addDays($cycleDays * $i);
            $endDate = $startDate->copy()->addDays($cycleDays);

            $subscription = Subscription::query()->create([
                'user_id' => $userId,
                'order_id' => $orderId,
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

    public function activatePlanSubscriptionsIfApplicable(Order $order): void
    {
        $order->loadMissing(['orderItems']);

        $planItem = $order->orderItems
            ->firstWhere('objectable_type', SubscriptionPlan::class);

        if ( ! $planItem) {
            return;
        }

        $now = now();

        $hasActive = Subscription::query()
            ->where('user_id', $order->customer_id)
            ->where('plan_id', (int) $planItem->objectable_id)
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>', $now)
            ->exists();

        if ($hasActive) {
            return;
        }

        $subscription = Subscription::query()
            ->where('user_id', $order->customer_id)
            ->where('plan_id', (int) $planItem->objectable_id)
            ->where('order_id', $order->id)
            ->where('status', Subscription::STATUS_PENDING)
            ->orderBy('start_date')
            ->first();

        if ( ! $subscription) {
            return;
        }

        $this->rolloverEntitlementsIfApplicable($subscription);

        $now = now();
        $durationDays = $subscription->start_date && $subscription->end_date
            ? (int) $subscription->start_date->diffInDays($subscription->end_date)
            : 0;
        $durationDays = max(1, $durationDays);

        $subscription->update([
            'status' => Subscription::STATUS_ACTIVE,
            'start_date' => $now,
            'end_date' => $now->copy()->addDays($durationDays),
        ]);
    }

    private function rolloverEntitlementsIfApplicable(Subscription $subscription): void
    {
        $subscription->loadMissing(['entitlements.product']);

        $previous = Subscription::query()
            ->where('user_id', $subscription->user_id)
            ->where('plan_id', $subscription->plan_id)
            ->whereKeyNot($subscription->id)
            ->whereNotNull('end_date')
            ->where('end_date', '<=', $subscription->start_date)
            ->orderBy('end_date', 'desc')
            ->with(['entitlements.product'])
            ->first();

        if ( ! $previous) {
            return;
        }

        $rolloverByProductId = $previous->entitlements
            ->filter(static fn(SubscriptionEntitlement $entitlement): bool => (bool) ($entitlement->product?->is_rollover ?? false))
            ->groupBy('product_id')
            ->map(static fn($group) => (int) $group->sum('remaining_quantity'));

        if ($rolloverByProductId->isEmpty()) {
            return;
        }

        foreach ($subscription->entitlements as $entitlement) {
            $rollover = (int) ($rolloverByProductId[(int) $entitlement->product_id] ?? 0);
            if ($rollover <= 0) {
                continue;
            }

            $entitlement->update([
                'remaining_quantity' => (int) $entitlement->remaining_quantity + $rollover,
            ]);
        }
    }
}
