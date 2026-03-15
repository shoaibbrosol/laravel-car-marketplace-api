<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use SoftDeletes;

    protected $table = 'subscription_plans';

    protected $appends = [
        'total_price',
        'total_order_price',
        'total_duration_days',
        'billing_cycle_human',
    ];

    protected $fillable = [
        'name',
        'code',
        'tag_line',
        'description',
        'billing_cycle_days',
        'number_of_cycle',
        'price_per_cycle',
        'auto_refund',
        'discount',
        'status',
    ];

    protected $casts = [
        'billing_cycle_days' => 'integer',
        'number_of_cycle' => 'integer',
        'price_per_cycle' => 'decimal:2',
        'auto_refund' => 'boolean',
        'discount' => 'decimal:2',
        'status' => 'string',
    ];

    public function getTotalPriceAttribute(): float
    {
        $pricePerCycle = (float) ($this->price_per_cycle ?? 0);
        $discount = (float) ($this->discount ?? 0);

        return max(0, $pricePerCycle - $discount);
    }

    public function getBillingCycleHumanAttribute(): string
    {
        $days = (int) ($this->billing_cycle_days ?? 0);

        return match ($days) {
            30 => 'month',
            15 => 'half month',
            7 => 'week',
            default => $days > 0 ? $days . ' days' : '',
        };
    }

    public function getTotalOrderPriceAttribute(): float
    {
        $cycles = (int) ($this->number_of_cycle ?? 1);

        return $cycles * $this->total_price;
    }

    public function getTotalDurationDaysAttribute(): int
    {
        $days = (int) ($this->billing_cycle_days ?? 0);
        $cycles = (int) ($this->number_of_cycle ?? 1);

        return $days * $cycles;
    }

    public function entitlements()
    {
        return $this->hasMany(PlanEntitlement::class, 'plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }
}
