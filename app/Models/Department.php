<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Category;
use App\Observers\Admin\v1\DepartmentObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\Admin\v1\DepartmentStatus;

/**
 * @property string $id
 * @property string $name
 * @property string $display_name
 * @property string $description
 * @property string $slug
 * @property string $icon
 * @property bool $status
 * @property bool $is_default
 * @property int $sort_order
 * @property | CarbonInterface $created_at
 * @property | CarbonInterface $updated_at
 * @property Collection<Category> $categories
 */

#[ObservedBy(classes: DepartmentObserver::class)]
final class Department extends Model
{
    use HasFactory , SoftDeletes;
    //use HasUlids;

    protected $table = 'departments';

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'slug',
        'icon',
        'is_default',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'status' => DepartmentStatus::class,
    ];

    /**
     * The categories that belong to the department.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function categories()
    {
        return $this->hasMany(
            related: Category::class,
            foreignKey: 'department_id',
            localKey: 'id'
        );
    }
}
