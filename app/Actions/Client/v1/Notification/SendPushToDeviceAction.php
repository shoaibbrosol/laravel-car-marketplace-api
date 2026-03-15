<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\SendPushToDevicePayload;
use App\Jobs\Admin\v1\PushNotificationJob;

final readonly class SendPushToDeviceAction
{
    public function handle(SendPushToDevicePayload $payload): object
    {
        return PushNotificationJob::dispatch(
            $payload->user_id,
            $payload->title,
            $payload->body,
            $payload->notifiable_id,
            $payload->notifiable_type,
            $payload->data,
            $payload->platform,
            $payload->is_silent,
        )->onQueue('notifications');
    }
}
