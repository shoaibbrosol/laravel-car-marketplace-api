<?php

namespace App\Services;

use App\Models\Quota;
use App\Models\QuotaHistory;
use Carbon\Carbon;

class QuotaService {
    public static function addQuota($payload) {
        if (empty($payload['validity'])) {
            $payload['validity'] = Carbon::now()->addMonths((int)getSetting('auction_quota_expiry_months'))->format('Y-m-d');
        }
        $remainingQuota = $totalQuota = $payload['quota'];
        $transaction_number = $payload['transaction_number'];
        unset($payload['transaction_number']);

        // check if user quota is available
        $oldQuotaRecord = Quota::where('user_id', $payload['user_id'])->first();
        if (!empty($oldQuotaRecord)) {
            $remainingQuota += $oldQuotaRecord->credit;
            $totalQuota += $oldQuotaRecord->allocated_credit;
        }

        $payload['credit'] = $remainingQuota;
        $payload['allocated_credit'] = $totalQuota;
        $payload['quota_type'] = "auction";
                
        $quota = Quota::updateOrCreate([
            "user_id" => $payload["user_id"],
        ], $payload);

        activity()
            ->performedOn($quota)
            ->causedBy(auth()->user())
            ->useLog($quota->wasRecentlyCreated ? 'quota_created' : 'quota_updated')
            ->withProperties(['method' => $quota->wasRecentlyCreated ? 'quota_created' : 'quota_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' ' . ($quota->wasRecentlyCreated ? 'created a new order with ID: ' : 'updated order with ID: ') . $quota->id);

        $historyPayload = [
            "quota_id" => $quota->id,
            "status" => "purchased",
            "payment_method" => $payload['payment_method'],
            "assigned_credit" => $payload['quota'],
            "validity" => $payload['validity'],
            "payment_status" => "paid",
            "transaction_number" => $transaction_number,
            "old_credit" => $oldQuotaRecord ? $oldQuotaRecord->credit : 0,
            "new_credit" => $totalQuota,
            "price" => getSetting('auction_quota_price'),
            "plan_id" => null
        ];

        self::createQuotaHistory($historyPayload);

        return $quota;
    }

    public static function createQuotaHistory($payload) {
        QuotaHistory::create($payload);
    }
}