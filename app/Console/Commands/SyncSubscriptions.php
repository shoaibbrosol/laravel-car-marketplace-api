<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Subscription;
use App\Models\SubscriptionEntitlement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class SyncSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire ended subscriptions and activate pending subscriptions when their start date arrives.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = now();

        DB::transaction(function () use ($now): void {
            $expiredSubscriptions = Subscription::query()
                ->where('status', Subscription::STATUS_ACTIVE)
                ->whereNotNull('end_date')
                ->where('end_date', '<=', $now)
                ->get();

            $affectedUserIds = $expiredSubscriptions->pluck('user_id')->unique()->toArray();

            Subscription::query()
                ->where('status', Subscription::STATUS_ACTIVE)
                ->whereNotNull('end_date')
                ->where('end_date', '<=', $now)
                ->update(['status' => Subscription::STATUS_EXPIRED]);

            $this->resetPostsForUsersWithoutActiveSubscriptions($affectedUserIds, $now);

            $candidates = Subscription::query()
                ->where('status', Subscription::STATUS_PENDING)
                ->whereNotNull('start_date')
                ->where('start_date', '<=', $now)
                ->whereNotNull('end_date')
                ->where('end_date', '>', $now)
                ->orderBy('start_date')
                ->lockForUpdate()
                ->get();

            $candidates
                ->groupBy(fn(Subscription $s) => $s->user_id . ':' . $s->plan_id)
                ->each(function ($group): void {
                    /** @var \Illuminate\Support\Collection<int,Subscription> $group */
                    $subscription = $group->sortByDesc('start_date')->first();
                    if ( ! $subscription) {
                        return;
                    }

                    $this->rolloverEntitlementsIfApplicable($subscription);

                    $subscription->update([
                        'status' => Subscription::STATUS_ACTIVE,
                    ]);
                });

            $upcoming = Subscription::query()
                ->where('status', Subscription::STATUS_PENDING)
                ->whereNotNull('start_date')
                ->where('start_date', '>', $now)
                ->whereNotNull('end_date')
                ->orderBy('start_date')
                ->lockForUpdate()
                ->get();

            $upcoming
                ->groupBy(fn(Subscription $s) => $s->user_id . ':' . $s->plan_id)
                ->each(function ($group) use ($now): void {
                    /** @var \Illuminate\Support\Collection<int,Subscription> $group */
                    $group = $group->sortBy('start_date')->values();

                    $next = $group->first();
                    if ( ! $next) {
                        return;
                    }

                    $hasActive = Subscription::query()
                        ->where('user_id', $next->user_id)
                        ->where('plan_id', $next->plan_id)
                        ->where('status', Subscription::STATUS_ACTIVE)
                        ->whereNotNull('start_date')
                        ->where('start_date', '<=', $now)
                        ->whereNotNull('end_date')
                        ->where('end_date', '>', $now)
                        ->exists();

                    if ($hasActive) {
                        return;
                    }

                    $this->rolloverEntitlementsIfApplicable($next);

                    $next->update([
                        'status' => Subscription::STATUS_ACTIVE,
                    ]);
                });
        });

        // Globally mark posts as expired when their post_expiry_date is in the past
        Post::query()
            ->whereDate('post_expiry_date', '<', $now->toDateString())
            ->where('status', '!=', 'expired')
            ->update(['status' => 'expired']);

        return self::SUCCESS;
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

    /**
     * Reset all posts to normal ad_type for users who no longer have active subscriptions.
     *
     * @param array<int> $userIds
     * @param \Carbon\Carbon $now
     */
    private function resetPostsForUsersWithoutActiveSubscriptions(array $userIds, $now): void
    {
        if (empty($userIds)) {
            return;
        }

        foreach ($userIds as $userId) {
            $hasActiveSubscription = Subscription::query()
                ->where('user_id', $userId)
                ->where('status', Subscription::STATUS_ACTIVE)
                ->whereNotNull('start_date')
                ->where('start_date', '<=', $now)
                ->whereNotNull('end_date')
                ->where('end_date', '>', $now)
                ->exists();

            if ( ! $hasActiveSubscription) {
                Post::query()
                    ->where('user_id', $userId)
                    ->update(['ad_type' => 'normal','feature_expiry_date'=>null]);
            }
        }
    }
}
