<?php

declare(strict_types=1);

namespace App\Actions\Mobile\v1\Notification;

use App\Http\Payloads\Mobile\v1\Notification\MarkNotificationsAsUnReadPayload;
use App\Models\Notification;

final readonly class MarkNotificationsAsUnReadAction
{
    public function handle(MarkNotificationsAsUnReadPayload $payload): array
    {
        if (empty($payload->notification_ids)) {
            $query = Notification::where('user_id', $payload->user_id)
                ->where('is_read', true);

            if ($payload->type) {
                $query->where('notification_type', $payload->type);
            }

            if ($payload->mark_older_than) {
                $query->where('created_at', '<=', now()->subDays($payload->mark_older_than));
            }

            $totalReadBefore = $query->count();
            $markedCount = $query->update([
                'is_read' => false,
                'read_at' => null,
            ]);

            $totalUnreadAfter = Notification::where('user_id', $payload->user_id)
                ->where('is_read', false)
                ->count();

            return [
                'marked_count' => $markedCount,
                'total_read_before' => $totalReadBefore,
                'total_unread_after' => $totalUnreadAfter,
                'is_single' => false,
            ];
        }

        if (count($payload->notification_ids) === 1) {
            $notification = Notification::findOrFail($payload->notification_ids[0]);

            if ($notification->user_id !== $payload->user_id) {
                throw new \Exception('Unauthorized to mark this notification as unread.');
            }
            $markedCount = !$notification->is_read ? 0 : (int) $notification->update([
                'is_read' => false,
                'read_at' => null,
            ]);

            return [
                'marked_count' => $markedCount,
                'notification_id' => $payload->notification_ids[0],
                'is_single' => true,
            ];
        }
        $query = Notification::whereIn('id', $payload->notification_ids)
            ->where('user_id', $payload->user_id)
            ->where('is_read', true);

        if ($payload->type) {
            $query->where('notification_type', $payload->type);
        }

        if ($payload->mark_older_than) {
            $query->where('created_at', '<=', now()->subDays($payload->mark_older_than));
        }

        $totalReadBefore = $query->count();
        $markedCount = $query->update([
            'is_read' => false,
            'read_at' => null,
        ]);

        $totalUnreadAfter = Notification::where('user_id', $payload->user_id)
            ->where('is_read', false)
            ->count();

        return [
            'marked_count' => $markedCount,
            'total_read_before' => $totalReadBefore,
            'total_unread_after' => $totalUnreadAfter,
            'is_single' => false,
        ];
    }
}
