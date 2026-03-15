<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Admin\v1\BrandStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property string $id
 * @property string $name
 * @property string $display_name
 * @property string $description
 * @property string $slug
 * @property string $logo
 * @property string $banner
 * @property string $meta_title
 * @property string $meta_description
 * @property string $meta_keywords
 * @property BrandStatus $status
 * @property bool $is_active
 * @property bool $is_featured
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<\App\Models\SubCategory> $subCategories
 */
final class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'slug',
        /* 'logo',
        'banner', */
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'is_active',
        'is_featured',
        'sort_order',
        'is_default',
    ];

    protected $casts = [
        'status' => BrandStatus::class,
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->ulid = (string) Str::ulid();
            $model->slug = $model->slug ?: Str::slug($model->name);
        });

        static::updating(function ($model) {
            if ($model->isDirty('name') && !$model->isDirty('slug')) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function getAutoDeleteRelations(): array
    {
        return [
            SubCategory::class,
        ];
    }

    public function subCategories()
    {
        return $this->belongsToMany(
            SubCategory::class,
            'brand_sub_categories', // pivot table name
            'brand_id',             // foreign key on the pivot table
            'sub_category_id',      // related key on the pivot table
            'id',                   // local key on the brands table
            'id'                    // related key on the sub_categories table
        )->withTimestamps();
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }
}
