<?php

namespace App\Actions\Client\v1\Subscriptions;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionEntitlement;
use App\Http\Payloads\Client\v1\Subscriptions\PurchaseSubscriptionPayload;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

final class PurchaseSubscriptionAction
{
    public function handle(int $userId, PurchaseSubscriptionPayload $payload): Subscription
    {
        return DB::transaction(function () use ($userId, $payload) {
            $plan = SubscriptionPlan::with('entitlements')->findOrFail($payload->planId);

            $cycleDays = (int) $plan->billing_cycle_days;
            $cycles = (int) ($payload->numberOfCycle ?? $plan->number_of_cycle ?? 1);
            $perCyclePrice = (float) ($plan->total_price ?? 0);
            $now = Carbon::now();

            $activePlanIds = Subscription::query()
                ->where('user_id', $userId)
                ->where('status', Subscription::STATUS_ACTIVE)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>', $now)
                ->pluck('plan_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            $active = Subscription::query()
                ->where('user_id', $userId)
                ->where('status', Subscription::STATUS_ACTIVE)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>', $now)
                ->latest('id')
                ->first();

            $isSamePlanRepurchase = $activePlanIds->count() === 1
                && $activePlanIds->first() === (int) $plan->id;

            if (! $isSamePlanRepurchase) {
                Subscription::query()
                    ->where('user_id', $userId)
                    ->where('status', Subscription::STATUS_PENDING)
                    ->update(['status' => Subscription::STATUS_CANCELLED]);
            }

            $anchor = $now;
            $firstStatus = Subscription::STATUS_ACTIVE;
            $activeSubscription = $active;

            if ($isSamePlanRepurchase) {
                $lastQueued = Subscription::query()
                    ->where('user_id', $userId)
                    ->where('plan_id', $plan->id)
                    ->whereIn('status', [Subscription::STATUS_ACTIVE, Subscription::STATUS_PENDING])
                    ->orderBy('end_date', 'desc')
                    ->first();

                $anchor = $lastQueued?->end_date?->copy() ?? $now;
                $firstStatus = Subscription::STATUS_PENDING;
            }

            for ($i = 0; $i < $cycles; $i++) {
                $startDate = $anchor->copy()->addDays($cycleDays * $i);
                $endDate = $startDate->copy()->addDays($cycleDays);

                $subscription = Subscription::create([
                    'user_id' => $userId,
                    'plan_id' => $plan->id,
                    'price' => $perCyclePrice,
                    'tag_line' => $plan->tag_line,
                    'description' => $plan->description,
                    'status' => $i === 0 ? $firstStatus : Subscription::STATUS_PENDING,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);

                foreach ($plan->entitlements as $planEntitlement) {
                    SubscriptionEntitlement::create([
                        'subscription_id' => $subscription->id,
                        'product_id' => $planEntitlement->product_id,
                        'expiring_unit' => $planEntitlement->monthly_unit,
                        'used_quantity' => 0,
                        'remaining_quantity' => $planEntitlement->monthly_unit,
                    ]);
                }

                if ($i === 0 && $firstStatus === Subscription::STATUS_ACTIVE) {
                    $activeSubscription = $subscription;
                }
            }

            return $activeSubscription->fresh(['plan', 'entitlements']);
        });
    }
}
