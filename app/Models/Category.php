<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Department;
use App\Models\SubCategory;
use App\Observers\Admin\v1\CategoryObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\Admin\v1\CategoryStatus;
use Illuminate\Support\Str;

/**
 * @property string $id
 * @property string $name
 * @property string $display_name
 * @property string $description
 * @property string $slug
 * @property string $icon
 * @property string status
 * @property bool $is_default
 * @property string $department_id
 * @property int $sort_order
 * @property | CarbonInterfaxe $created_at
 * @property | CarbonInterface $updated_at
 * * @property Collection<SubCategory> $sub_categories
 * @property-read Department $department
 */

#[ObservedBy(classes: CategoryObserver::class)]
final class Category extends Model
{
    use HasFactory , SoftDeletes; 
    //use HasUlids;

    protected $table = 'categories';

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
        'department_id',
    ];

    protected $casts = [
        'status' => CategoryStatus::class,
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
    ];
    /**
     * The department that the category belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function department()
    {
        return $this->belongsTo(
            related: Department::class,
            foreignKey: 'department_id',
            ownerKey: 'id'
        );
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->ulid = (string) Str::ulid();
        });
    }
    /**
     * The subcategories that belong to the category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subCategories()
    {
        return $this->hasMany(
            related: SubCategory::class,
            foreignKey: 'category_id',
            localKey: 'id'
        );
    }
}
