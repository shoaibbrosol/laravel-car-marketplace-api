<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_PENDING = 'pending';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_PENDING,
        self::STATUS_EXPIRED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'user_id',
        'order_id',
        'plan_id',
        'price',
        'tag_line',
        'description',
        'status',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'status' => 'string',
        'price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function entitlements()
    {
        return $this->hasMany(SubscriptionEntitlement::class, 'subscription_id');
    }

    public function isActive()
    {
        $now = now();

        return $this->status === self::STATUS_ACTIVE
            && $this->start_date
            && $this->start_date->lessThanOrEqualTo($now)
            && $this->end_date
            && $this->end_date->isFuture();
    }

    public function isExpired(): bool
    {
        $now = now();

        return $this->end_date !== null
            && $this->end_date->lessThanOrEqualTo($now);
    }
}
