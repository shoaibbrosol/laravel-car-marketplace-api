<?php

namespace App\Actions\Admin\v1\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use App\Models\PlanEntitlement;
use App\Http\Payloads\Admin\v1\SubscriptionPlans\CreateSubscriptionPlanPayload;
use Illuminate\Support\Facades\DB;

final class CreateSubscriptionPlanAction
{
    public function handle(CreateSubscriptionPlanPayload $payload): SubscriptionPlan
    {
        return DB::transaction(function () use ($payload) {
            $plan = SubscriptionPlan::create([
                'name' => $payload->name,
                'code' => $payload->code,
                'tag_line' => $payload->tagLine,
                'description' => $payload->description,
                'billing_cycle_days' => $payload->billingCycleDays,
                'number_of_cycle' => $payload->numberOfCycle,
                'price_per_cycle' => $payload->pricePerCycle,
                'auto_refund' => $payload->autoRefund,
                'discount' => $payload->discount,
            ]);

            if (!empty($payload->entitlements)) {
                foreach ($payload->entitlements as $entitlement) {
                    PlanEntitlement::create([
                        'plan_id' => $plan->id,
                        'product_id' => $entitlement['product_id'],
                        'monthly_unit' => $entitlement['monthly_unit'],
                        'validity_date' => $entitlement['validity_date'] ?? null,
                        'rebate_allowed' => $entitlement['rebate_allowed'] ?? false,
                        'priority_level' => $entitlement['priority_level'] ?? 0,
                    ]);
                }
            }

            return $plan->fresh(['entitlements']);
        });
    }
}
