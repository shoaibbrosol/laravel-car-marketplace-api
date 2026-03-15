<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionFieldOption extends Model
{
    protected $fillable = [
        'name',
        'score',
        'sort_order',
        'type',
        'inspection_field_id',
        'key',
        'n_associated_fields'
    ];
    public function field()
    {
        return $this->belongsTo(InspectionField::class, 'inspection_field_id');
    }
}
