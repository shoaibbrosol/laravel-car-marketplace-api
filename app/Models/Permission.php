<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Permission extends SpatiePermission
{
    use SoftDeletes;

    protected $fillable = ['name', 'guard_name', 'is_active' , 'module_name', 'sub_module_name', 'sort_order', 'is_default', 'is_active', 'title'];
    
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $hidden = ['pivot'];


    /**
     * Users that have this permission.
     */
    public function users(): MorphToMany
    {
        return $this->morphedByMany(
            User::class,
            'model',
            'model_has_permissions',
            'permission_id',
            'model_id'
        );
    }

   public function getAutoDeleteRelations(): array
    {
        return [
            'users'
        ];
    }
}
