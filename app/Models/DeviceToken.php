<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceToken extends Model
{
    use SoftDeletes;

    protected $table = 'device_tokens';

    protected $fillable = [
        'user_id',
        'device_id',
        'device_token',
        'platform',
        'fcm_instance',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * User relation
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /* ============================
     |  Platform Helpers
     ============================ */

    public function isIos(): bool
    {
        return $this->platform === 'ios';
    }

    public function isAndroid(): bool
    {
        return $this->platform === 'android';
    }

    public function isWeb(): bool
    {
        return $this->platform === 'web';
    }
    
}
