<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Otp extends Model
{
    protected $table = 'otps';
    protected $fillable = [
        'otp',
        'objectable_type',
        'objectable_id',
        'expiry',
        'status',
        'phone_number',
        'channel',
        'resend_count',
    ];
}
