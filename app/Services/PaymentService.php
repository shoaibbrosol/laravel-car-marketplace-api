<?php

namespace App\Services;

use App\Models\Quota;

class PaymentService {
    public static function processPaymentDetails($model, $payload) {       
        if ($payload['is_quota']) {
            self::processQuota($payload);
        }

        self::addDetails($payload, $model);
        return true;
    }

    private static function addDetails($payload, $model) {
        $model->payment()->create($payload);
    }

    private static function processQuota($payload) {
        $quota = Quota::where('user_id', auth()->id())->first();
        if (!empty($quota)) {
            $old_quota = $quota->credit;
            $quota->credit -= 1;
            $quota->save();

            $historyPayload = [
                "quota_id" => $quota->id,
                "status" => "spent",
                "payment_method" => null,
                "payment_status" => "paid",
                "transaction_number" => $payload['transaction_id'],
                "old_credit" => $old_quota,
                "new_credit" => $quota->credit,
                "price" => null,
                "plan_id" => null,
                "is_quota" => $payload['is_quota']
            ];

            QuotaService::createQuotaHistory($historyPayload);
        }
    }
}