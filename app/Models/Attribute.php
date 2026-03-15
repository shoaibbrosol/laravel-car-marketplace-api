<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use App\Traits\HasSortOrder;

final class Attribute extends BaseModel
{
    use HasFactory, HasUlids, SoftDeletes, HasSortOrder;

    protected $recursiveRelations = ['attributeValues','subCategories'];
    protected $fillable = [
        'name',
        'is_required',
        'type', // specification | feature
        'section_type', // group
        'engine_type_excluded',
        'input_type',
        'field_length',
        'is_default',
        'sort_order',
        'slug',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function uniqueIds(): array
    {
        // Auto-generate ULID for the non-PK `ulid` column on create
        return ['ulid'];
    }

    public function getAutoDeleteRelations(): array
    {
        return [
            'attributeValues',
            'subCategories',
        ];
    }

    

    public function attributeValues()
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function subCategories()
    {
        return $this->belongsToMany(SubCategory::class, 'sub_category_attributes')->withPivot('id');
    }

    

}
