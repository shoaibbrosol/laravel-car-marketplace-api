<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class NewsletterSubscription extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'newsletter_subscriptions';

    protected $fillable = [
        'user_id',
        'email',
        'source',
        'ip',
        'user_agent',
        'subscribed_at',
        'unsubscribed_at',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'subscribed_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
    ];
}
