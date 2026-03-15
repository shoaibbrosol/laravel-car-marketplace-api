<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class BannerMedia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'banner_media';

    protected $fillable = [
        'new_banner_id',
        'grid',
        'alt_text',
        'sort',
        'link',
        'app_link',
        'slug',
        'make_slug',
        'model_slug',
        'variant_slug',
        'path',
        'layout',
        'is_default',
    ];

    protected $casts = [
        'new_banner_id' => 'integer',
        'sort' => 'integer',
        'is_default' => 'boolean',
    ];

    public function banner()
    {
        return $this->belongsTo(Banner::class, 'new_banner_id', 'id');
    }
}
