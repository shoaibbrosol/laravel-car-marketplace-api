<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionSection extends Model
{
    protected $fillable = [
        'name',
        'inspection_group_id',
        'score',
        'sort_order',
        'key'
    ];
    public function fields()
    {
        return $this->hasMany(InspectionField::class, 'inspection_section_id');
    }
}
