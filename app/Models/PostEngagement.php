<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class PostEngagement extends Model
{
    protected $table = 'post_engagements';

    protected $fillable = [
        'post_id',
        'views',
        'calls',
        'messages',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
