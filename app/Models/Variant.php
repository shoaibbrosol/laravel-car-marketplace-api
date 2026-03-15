<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

final class Variant extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'variants';
    protected $recursiveRelations = ['variantAttributeValues', 'medias'];
    protected $fillable = [
        'id',
        'name',
        'display_name',
        'price',
        'currency',
        'description',
        'slug',
        'icon',
        'is_active',
        'is_default',
        'sort_order',
        'model_id',
        'sub_category_id',
        'status',
        'launch_year',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
        'launch_year' => 'integer',
    ];

    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class, 'model_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function variantAttributeValues()
    {
        return $this->hasMany(VariantAttributeValue::class, 'variant_id');
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    protected static function booted(): void
    {
        static::creating(function ($model): void {
            $model->ulid = (string) Str::ulid();
        });

        // When restoring
        static::restoring(function ($variant): void {
            $variant->medias()->withTrashed()->get()->each(function ($media): void {
                $media->restore();
            });
        });
    }


}
