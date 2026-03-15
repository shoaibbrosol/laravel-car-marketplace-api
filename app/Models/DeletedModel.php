<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeletedModel extends Model
{
    protected $table = 'deleted_models';

    protected $fillable = [
        'original_type',
        'original_id',
        'data',
        'deleted_mode',
        'deleted_at',
        'parent_id',
        'is_pivot',
        'pivot_table',
    ];

    protected $casts = [
        'data' => 'array',
        'deleted_at' => 'datetime',
        'is_pivot' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(DeletedModel::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(DeletedModel::class, 'parent_id');
    }
}
