<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $plans = [
            [
                'name' => 'Starter Plan',
                'code' => 'starter_plan',
                'tag_line' => 'Best for getting started',
                'description' => 'Starter plan for basic monthly usage and access to core features.',
                'billing_cycle_days' => 45,
                'number_of_cycle' => 2,
                'price_per_cycle' => 1999,
                'auto_refund' => 0,
                'discount' => 0,
                'entitlements' => [
                    ['product_code' => 'normal_ads', 'monthly_unit' => 10, 'priority_level' => 2],
                    ['product_code' => 'auction', 'monthly_unit' => 1, 'priority_level' => 3],
                ],
            ],
            [
                'name' => 'Pro Plan',
                'code' => 'pro_plan',
                'tag_line' => 'More ads, more visibility',
                'description' => 'Pro plan for power users who need higher monthly limits and premium exposure.',
                'billing_cycle_days' => 45,
                'number_of_cycle' => 2,
                'price_per_cycle' => 4999,
                'auto_refund' => 0,
                'discount' => 0,
                'entitlements' => [
                    ['product_code' => 'feature_ads', 'monthly_unit' => 5, 'priority_level' => 1],
                    ['product_code' => 'normal_ads', 'monthly_unit' => 25, 'priority_level' => 2],
                    ['product_code' => 'auction', 'monthly_unit' => 3, 'priority_level' => 3],
                ],
            ],
            [
                'name' => 'Business Plan',
                'code' => 'business_plan',
                'tag_line' => 'Maximum limits for teams',
                'description' => 'Business plan with high volume entitlements and access to all services.',
                'billing_cycle_days' => 45,
                'number_of_cycle' => 2,
                'price_per_cycle' => 8999,
                'auto_refund' => 0,
                'discount' => 0,
                'entitlements' => [
                    ['product_code' => 'feature_ads', 'monthly_unit' => 15, 'priority_level' => 1],
                    ['product_code' => 'normal_ads', 'monthly_unit' => 100, 'priority_level' => 2],
                    ['product_code' => 'auction', 'monthly_unit' => 10, 'priority_level' => 3],
                    ['product_code' => 'inspection', 'monthly_unit' => 5, 'priority_level' => 4],
                ],
            ],
        ];

        foreach ($plans as $plan) {
            DB::table('subscription_plans')->updateOrInsert(
                ['code' => $plan['code']],
                [
                    'name' => $plan['name'],
                    'code' => $plan['code'],
                    'tag_line' => $plan['tag_line'],
                    'description' => $plan['description'],
                    'billing_cycle_days' => $plan['billing_cycle_days'],
                    'number_of_cycle' => $plan['number_of_cycle'],
                    'price_per_cycle' => $plan['price_per_cycle'],
                    'auto_refund' => $plan['auto_refund'],
                    'discount' => $plan['discount'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $planId = DB::table('subscription_plans')->where('code', $plan['code'])->value('id');

            foreach ($plan['entitlements'] as $entitlement) {
                $productId = DB::table('subscription_products')->where('code', $entitlement['product_code'])->value('id');

                if (!$productId) {
                    continue;
                }

                DB::table('plan_entitlements')->updateOrInsert(
                    [
                        'plan_id' => $planId,
                        'product_id' => $productId,
                    ],
                    [
                        'plan_id' => $planId,
                        'product_id' => $productId,
                        'monthly_unit' => $entitlement['monthly_unit'],
                        'validity_date' => null,
                        'rebate_allowed' => 0,
                        'priority_level' => $entitlement['priority_level'] ?? 0,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        }
    }
}
