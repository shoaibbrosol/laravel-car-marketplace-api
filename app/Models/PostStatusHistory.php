<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class PostStatusHistory extends Model
{
    protected $table = 'post_status_histories';

    protected $fillable = [
        'post_id',
        'from_status',
        'to_status',
        'changed_by',
        'reason',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
