<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionEntitlement extends Model
{
    protected $fillable = [
        'subscription_id',
        'product_id',
        'expiring_unit',
        'used_quantity',
        'remaining_quantity',
    ];

    protected $casts = [
        'used_quantity' => 'integer',
        'remaining_quantity' => 'integer',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }

    public function product()
    {
        return $this->belongsTo(SubscriptionProduct::class, 'product_id');
    }
}
