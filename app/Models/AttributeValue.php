<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use App\Traits\HasSortOrder;

final class AttributeValue extends BaseModel
{
    use HasFactory, HasUlids, SoftDeletes, HasSortOrder;

    protected $fillable = [
        'attribute_id',
        'name',
        'slug',
        'value',
        'sort_order',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function subCategories()
    {
        return $this->belongsToMany(SubCategory::class, 'sub_category_values');
    }

    public function posts(): void
    {
        //return $this->belongsToMany(Post::class, 'post_values');
    }
}
