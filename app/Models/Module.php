<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Module extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'category',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function products()
    {
        return $this->hasMany(SubscriptionProduct::class, 'module_id');
    }
}
