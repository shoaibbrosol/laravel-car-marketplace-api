<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;
    
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'notification_type',
        'notification_title',
        'notification_msg',
        'additional_parameters',
        'click_action_url',
        'image',
        'is_read',
        'is_sent',
        'sent_at',
        'read_at',
        'sent_from_ip',
        'notifiable_id',
        'notifiable_type',
    ];

    protected $casts = [
        'additional_parameters' => 'array',
        'is_read' => 'boolean',
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    /* ============================
     |  Relationships
     ============================ */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Polymorphic relation
     * Example: Order, Message, Ticket, etc.
     */
    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    /* ============================
     |  State Helpers
     ============================ */

    public function markAsRead(): void
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }

    public function markAsUnread(): void
    {
        $this->update([
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    public function markAsSent(): void
    {
        if (!$this->is_sent) {
            $this->update([
                'is_sent' => true,
                'sent_at' => now(),
            ]);
        }
    }

}