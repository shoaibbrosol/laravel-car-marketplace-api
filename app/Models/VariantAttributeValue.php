<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Support\Str;
use App\Models\BaseModel;

final class VariantAttributeValue extends BaseModel
{
    use HasFactory;

    protected $table = 'variant_attribute_values';

    protected $fillable = [
        'variant_id',
        'attribute_id',
        'attribute_value_id',
        'custom_value',
    ];

    
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->ulid = (string) Str::ulid();
        });
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function attributeValue()
    {
        return $this->belongsTo(AttributeValue::class);
    }
}
