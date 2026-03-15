<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotaHistory extends Model
{
    protected $table = 'users_quota_histories';

    protected $fillable = ['quota_id', 'old_credit', 'validity', 'assigned_credit', 'new_credit', 'price', 'payment_method', 'payment_status', 'transaction_number', 'status', 'plan_id'];

    public function quota() {
        return $this->belongsTo(Quota::class);
    }
}
