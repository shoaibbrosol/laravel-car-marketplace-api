<?php

namespace App\Actions\Admin\v1\Subscriptions;

use App\Http\Payloads\Admin\v1\Subscriptions\UpdateSubscriptionPayload;
use App\Models\Subscription;

final class UpdateSubscriptionAction
{
    public function handle(UpdateSubscriptionPayload $payload): Subscription
    {
        return Subscription::updateOrCreate([
            'user_id' => $payload->user_id,
            'plan_id' => $payload->plan_id
        ],
        [
            'user_id' => $payload->user_id,
            'plan_id' => $payload->plan_id,
            'start_date' => $payload->start_date,
            'end_date' => $payload->end_date,
            'status' => $payload->status,
            'auto_renewal' => $payload->auto_renewal,
        ]);
    }
}
