<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'item_id',
        'subscription_product_id',
        'objectable_id',
        'objectable_type',
        'quantity',
        'price',
        'sub_total',
        'discount',
        'total_amount',
        'meta_data',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'float',
        'sub_total' => 'float',
        'discount' => 'float',
        'total_amount' => 'float',
        'meta_data' => 'array',
    ];

    /**
     * Get the parent order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the item
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get the objectable model (polymorphic)
     */
    public function objectable()
    {
        return $this->morphTo();
    }

    public function subscriptionProduct(){
        return $this->belongsTo(SubscriptionProduct::class);
    }
}
