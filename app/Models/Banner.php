<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Banner extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'banners';

    protected $fillable = [
        'position',
        'grid',
        'layout',
        'view_at',
        'is_default',
    ];

    protected $casts = [
        'position' => 'integer',
        'view_at' => 'string',
        'is_default' => 'boolean',
    ];

    public function medias()
    {
        return $this->hasMany(BannerMedia::class, 'new_banner_id', 'id');
    }
}
