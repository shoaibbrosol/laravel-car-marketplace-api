<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Traits\HasSortOrder;

final class VehicleModel extends Model
{
    use HasFactory, SoftDeletes, HasSortOrder;

    protected $table = 'models';

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'detail_description',
        'slug',
        'icon',
        'is_active',
        'is_default',
        'sort_order',
        'year',
        'make_id',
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
     * VehicleModel belongs to Year
     */
    public function year()
    {
        return $this->belongsTo(
            related: Year::class,
            foreignKey: 'year_id',
            ownerKey: 'id'
        );
    }

    /**
     * One-to-one: VehicleModel -> Make
     */
    public function make()
    {
        return $this->belongsTo(
            related: Make::class,
            foreignKey: 'make_id',
            ownerKey: 'id'
        );
    }

    /**
     * Many-to-many: VehicleModel <-> SubCategory
     */
    public function subCategories()
    {
        return $this->belongsToMany(
            related: SubCategory::class,
            table: 'model_sub_category',
            foreignPivotKey: 'model_id',
            relatedPivotKey: 'sub_category_id'
        )->withTimestamps();
    }

    public function bodyType()
    {
        return $this->belongsToMany(
            related: SubCategory::class,
            table: 'model_sub_category',
            foreignPivotKey: 'model_id',
            relatedPivotKey: 'sub_category_id'
        )->withTimestamps();
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function variants()
    {
        return $this->hasMany(
            related: Variant::class,
            foreignKey: 'model_id',
            localKey: 'id'
        );
    }
}
