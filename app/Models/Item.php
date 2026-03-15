<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';

    protected $fillable = [
        'name',
        'slug',
        'objectable_type', // Note: typo in database column name (missing 'e')
        'price',
        'discount',
        'total',
        'quantity',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'price' => 'float',
        'discount' => 'float',
        'total' => 'float',
        'quantity' => 'integer',
    ];

}
