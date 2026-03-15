<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Category;
use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Enums\Admin\v1\SubCategoryStatus;

final class SubCategory extends Model
{
    use HasFactory, SoftDeletes;
    //use HasUlids;

    protected $table = 'sub_categories';

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'slug',
        'icon',
        'status',
        'is_active',
        'is_default',
        'sort_order',
        'category_id',
    ];
    
    protected $casts = [
        'status' => SubCategoryStatus::class,
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->ulid = (string) Str::ulid();
        });
    }

    public function getAutoDeleteRelations(): array
    {
        return [
            'categories',
        ];
    }
    /**
     * The Category that the sub category belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(
            related: Category::class,
            foreignKey: 'category_id',
            ownerKey: 'id'
        );
    }

    /**
     * Attributes linked to this subcategory.
     */
    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'sub_category_attributes');
    }

    /**
     * Many-to-many: SubCategory <-> Make
     */
    public function makes()
    {
        return $this->belongsToMany(
            related: Make::class,
            table: 'make_sub_category',
            foreignPivotKey: 'sub_category_id',
            relatedPivotKey: 'make_id'
        )->withTimestamps();
    }

    /**
     * Many-to-many: SubCategory <-> VehicleModel
     */
    public function models()
    {
        return $this->belongsToMany(
            related: VehicleModel::class,
            table: 'model_sub_category',
            foreignPivotKey: 'sub_category_id',
            relatedPivotKey: 'model_id'
        )->withTimestamps();
    }

    /**
     * Polymorphic media attached to SubCategory.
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
