<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\SoftDeleteNotificationPayload;
use App\Models\Notification;

final readonly class SoftDeleteNotificationAction
{
    public function handle(SoftDeleteNotificationPayload $payload): array
    {
        $query = Notification::whereIn('id', $payload->notification_ids);

        $totalBefore = $query->count();

        if ($payload->force) {
            $markedCount = $query->forceDelete();
        } else {
            $markedCount = $query->delete();
        }
        $totalAfter = Notification::whereNull('deleted_at')->count();

        return [
            'marked_count' => $markedCount,
            'total_before' => $totalBefore,
            'total_after' => $totalAfter,
        ];
    }
}
