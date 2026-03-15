<?php

namespace Database\Seeders\v1;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $user = User::query()->first();
        if (!$user) {
            $user = User::query()->create([
                'name' => 'Test User',
                'email' => 'test.user@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        $planId = DB::table('subscription_plans')->where('code', 'starter_plan')->value('id');
        if (!$planId) {
            return;
        }

        $plan = DB::table('subscription_plans')->where('id', $planId)->first();

        $startDate = $now->copy();
        $endDate = $now->copy()->addDays(30);

        DB::table('subscriptions')->updateOrInsert(
            [
                'user_id' => $user->id,
                'plan_id' => $planId,
            ],
            [
                'user_id' => $user->id,
                'plan_id' => $planId,
                'tag_line' => $plan?->tag_line,
                'description' => $plan?->description,
                'status' => 'active',
                'start_date' => $startDate,
                'end_date' => $endDate,
                'updated_at' => $now,
                'created_at' => $now,
                'deleted_at' => null,
            ]
        );

        $subscriptionId = DB::table('subscriptions')
            ->where('user_id', $user->id)
            ->where('plan_id', $planId)
            ->value('id');

        if (!$subscriptionId) {
            return;
        }

        $planEntitlements = DB::table('plan_entitlements')->where('plan_id', $planId)->get();

        foreach ($planEntitlements as $entitlement) {
            DB::table('subscription_entitlements')->updateOrInsert(
                [
                    'subscription_id' => $subscriptionId,
                    'product_id' => $entitlement->product_id,
                ],
                [
                    'subscription_id' => $subscriptionId,
                    'product_id' => $entitlement->product_id,
                    'expiring_unit' => $entitlement->monthly_unit,
                    'used_quantity' => 0,
                    'remaining_quantity' => $entitlement->monthly_unit,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
