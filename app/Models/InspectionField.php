<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionField extends Model
{
    protected $fillable = [
        'name',
        'inspection_section_id',
        'inspection_sub_group_id',
        'inspector_sub_group_id',
        'score',
        'sort_order',
        'key'
    ];
    public function section()
    {
        return $this->belongsTo(InspectionSection::class, 'inspection_section_id');
    }

    public function options()
    {
        return $this->hasMany(InspectionFieldOption::class, 'inspection_field_id');
    }
    public function subGroup()
    {
        return $this->belongsTo(InspectionSubGroup::class, 'inspection_sub_group_id');
    }
}
