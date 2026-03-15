<?php 

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Role extends SpatieRole
{
    use SoftDeletes;

    protected static string $model = User::class;

    // Optional: if you added status or other custom fields
    protected $fillable = ['name', 'guard_name', 'is_active', 'is_default', 'sort_order', 'title'];

    protected $hidden = ['pivot'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

  public function users(): MorphToMany
    {
        return $this->morphedByMany(
            static::$model,  // Or static::$model if you set it properly
            'model',
            'model_has_roles',
            'role_id',
            'model_id'
        );
    }

    public function getAutoDeleteRelations(): array
    {
        return [
            //'users'
        ];
    }

}