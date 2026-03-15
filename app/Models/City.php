<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class City extends BaseModel
{
    protected $table = 'cities';

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'is_default',
        'sort_order',
        'province_id',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }
}
