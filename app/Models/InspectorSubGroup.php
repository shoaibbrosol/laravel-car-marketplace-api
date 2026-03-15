<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectorSubGroup extends Model
{
    protected $fillable = [
        'name',
        'inspection_group_id'
    ];
    public function fields(){
        return $this->hasMany(InspectionField::class, 'inspector_sub_group_id');
    }
    public function reports()
    {
        return $this->hasMany(InspectionReport::class, 'inspector_sub_group_id');
    }
}
