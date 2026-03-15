<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class InspectionMedia extends Model
{
    protected $fillable = [
        'name',
        'local_path',
        's3_path',
        'mediable_id',
        'mediable_type',
        'sort_order',
        'status',
        'error',
        'disk'
    ];

    // auto include these fields in API response
    protected $appends = ['url'];

    public function mediable()
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): ?string
    {
        if ($this->disk === 's3' && $this->s3_path) {
            return Storage::disk('s3')->url($this->s3_path);
        }

        // pending/local
        return $this->local_path ? url(Storage::url($this->local_path)) : null;
    }

}
