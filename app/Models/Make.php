<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

final class Make extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'makes';

    protected $fillable = [
        'name',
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
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->ulid = (string) Str::ulid();
        });
    }

    /**
     * Many-to-many: Make <-> SubCategory
     */
    public function subCategories()
    {
        return $this->belongsToMany(
            related: SubCategory::class,
            table: 'make_sub_category',
            foreignPivotKey: 'make_id',
            relatedPivotKey: 'sub_category_id'
        )->withTimestamps();
    }

    /**
     * One-to-one: Make -> VehicleModel
     */
    public function vehicleModels()
    {
        return $this->hasMany(
            related: VehicleModel::class,
            foreignKey: 'make_id',
            localKey: 'id'
        );
    }

    /**
     * Polymorphic medias attached to Make.
     */
    public function media()
    {
        return $this->morphOne(Media::class, 'mediaable');
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }
}

