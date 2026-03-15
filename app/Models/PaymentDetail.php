<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends BaseModel
{
    protected $table = "payment_details";

    protected $fillable = [
        "paymentable_type",
        "paymentable_id",
        "transaction_id",
        "transaction_number",
        "payment_method",
        "payment_status",
        "response",
        "amount"
    ];

     /**
     * Polymorphic relation to the owning model.
     */
    public function paymentable()
    {
        return $this->morphTo();
    }
}
