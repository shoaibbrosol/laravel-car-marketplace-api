<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

final class Country extends BaseModel
{
    protected $table = 'countries';

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'is_default',
        'sort_order',
    ];

    public function provinces(): HasMany
    {
        return $this->hasMany(Province::class);
    }
}
