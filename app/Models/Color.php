<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Color extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'value',
        'display_name',
        'description',
        'slug',
        'icon',
        'is_active',
        'is_default',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class, 'color_id');
    }
}
