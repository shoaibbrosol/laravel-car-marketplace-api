<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class SubscriptionProduct extends Model
{
    use SoftDeletes;

    protected $table = 'subscription_products';

    protected $fillable = [
        'module_id',
        'name',
        'code',
        'slug',
        'objectable_type',
        'type',
        'price',
        'rules',
        'is_rollover',
        'rollover_rule',
        'discount',
        'total',
        'quantity',
        'meta',
        'duration',
        'priority_level',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'type' => 'string',
        'price' => 'decimal:2',
        'rules' => 'array',
        'is_rollover' => 'boolean',
        'rollover_rule' => 'array',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'quantity' => 'integer',
        'meta' => 'array',
        'is_featured' => 'boolean',
        'status' => 'string',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function planEntitlements()
    {
        return $this->hasMany(PlanEntitlement::class, 'product_id');
    }

    public function subscriptionEntitlements()
    {
        return $this->hasMany(SubscriptionEntitlement::class, 'product_id');
    }

    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'objectable');
    }
}
