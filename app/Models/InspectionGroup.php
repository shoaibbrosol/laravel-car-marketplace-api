<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionGroup extends Model
{
    protected $fillable = [
        'name',
    ];
    public function subGroups()
    {
        return $this->hasMany(InspectorSubGroup::class, 'inspection_group_id');
    }
}
