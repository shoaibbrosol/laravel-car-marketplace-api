<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Activity;

class Payment extends Model
{

    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'payment_gateway_id',
        'transaction_number',
        'status',
        'success_response',
        'failed_response',
        'amount',
        'meta',
    ];

    protected $casts = [
        'success_response' => 'array',
        'failed_response' => 'array',
        'meta' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'payment_gateway_id');
    }

    public function medias()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }
}
