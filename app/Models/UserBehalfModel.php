<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserBehalfModel extends Model
{
    protected $table = 'users_behalf';

    protected $fillable = ['agent_id', 'user_id', 'object_type', 'object_id', 'action', 'action_by'];

    public function sale_agent() {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function object() {
        return $this->morphTo();
    }
}
