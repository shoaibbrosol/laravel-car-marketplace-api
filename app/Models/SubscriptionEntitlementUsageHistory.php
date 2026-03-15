<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionEntitlementUsageHistory extends Model
{
    protected $table = 'subscription_entitlement_usage_histories';

    protected $fillable = [
        'user_id',
        'subscription_id',
        'subscription_entitlement_id',
        'product_id',
        'product_slug',
        'quantity',
        'used_quantity_after',
        'remaining_quantity_after',
        'objectable_id',
        'objectable_type',
        'meta',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'used_quantity_after' => 'integer',
        'remaining_quantity_after' => 'integer',
        'objectable_id' => 'integer',
        'meta' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function subscriptionEntitlement()
    {
        return $this->belongsTo(SubscriptionEntitlement::class, 'subscription_entitlement_id');
    }

    public function product()
    {
        return $this->belongsTo(SubscriptionProduct::class, 'product_id');
    }
}
