<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Quota extends Model
{
    protected $table = 'users_quotas';

    protected $fillable = ['user_id', 'credit', 'total_quota', 'validity', 'quota_type', 'allocated_credit'];

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
