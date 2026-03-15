<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Area extends BaseModel
{
    protected $table = 'areas';

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'is_default',
        'sort_order',
        'city_id',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
