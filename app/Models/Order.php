<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'order_number',
        'quantity',
        'sub_total',
        'processing_fee',
        'discount',
        'total_amount',
        'settled_order',
        'settled_amount',
        'status',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'sub_total' => 'float',
        'processing_fee' => 'float',
        'discount' => 'float',
        'total_amount' => 'float',
        'settled_order' => 'array',
        'settled_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get all payments for this order (polymorphic)
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'order_id');
    }
}
