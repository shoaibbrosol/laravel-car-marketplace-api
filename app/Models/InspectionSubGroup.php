<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionSubGroup extends Model
{
    protected $fillable = [
        'name',
        'inspection_group_id'
    ];
}
