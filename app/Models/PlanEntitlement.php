<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanEntitlement extends Model
{
    protected $fillable = [
        'product_id',
        'plan_id',
        'monthly_unit',
        'validity_date',
        'rebate_allowed',
        'priority_level',
    ];

    protected $casts = [
        'validity_date' => 'datetime',
        'rebate_allowed' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(SubscriptionProduct::class, 'product_id');
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }
}
