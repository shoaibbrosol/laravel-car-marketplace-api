<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table = 'banks';

    protected $fillable = [
        'name',
        'slug',
        'processing_fee',
        'minimum_amount',
        'maximum_amount',
        'production_keys',
        'sandbox_keys',
        'is_production',
        'is_active',
    ];

    protected $casts = [
        'production_keys' => 'array',
        'sandbox_keys' => 'array',
        'is_production' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function paymentGateways()
    {
        return $this->hasMany(PaymentGateway::class);
    }

    /**
     * Get active keys based on is_production flag
     */
    public function getActiveKeys(): ?array
    {
        return $this->is_production ? $this->production_keys : $this->sandbox_keys;
    }
}