<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\GetUnreadCountPayload;
use App\Models\Notification;

final readonly class GetUnreadCountAction
{
    /**
     * Get unread notification count
     */
    public function handle(GetUnreadCountPayload $payload): int
    {
        return Notification::where('user_id', $payload->user_id)
            ->where('is_read', false)
            ->when($payload->type, function($query) use($payload){
                $query->where('notification_type', $payload->type);
            })->count();
    }
}