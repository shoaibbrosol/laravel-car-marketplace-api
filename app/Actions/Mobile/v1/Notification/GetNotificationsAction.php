<?php

declare(strict_types=1);

namespace App\Actions\Mobile\v1\Notification;

use App\Http\Payloads\Mobile\v1\Notification\GetNotificationsPayload;
use App\Models\Notification;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;

final readonly class GetNotificationsAction
{
    public function handle(GetNotificationsPayload $payload): array
    {
        $allowedSortBy = ['created_at', 'notification_title', 'id'];
        $sortBy = in_array($payload->sort_by, $allowedSortBy) ? $payload->sort_by : 'created_at';
        $sortOrder = strtolower($payload->sort_order) === 'asc' ? 'asc' : 'desc';

        $baseQuery = Notification::query()
            ->where('user_id', $payload->user_id)
            ->when(!is_null($payload->is_read), fn($q) => $q->where('is_read', $payload->is_read))
            ->when($payload->type, fn($q) => $q->where('notification_type', $payload->type))
            ->when($payload->start_date, fn($q) => $q->whereDate('created_at', '>=', $payload->start_date))
            ->when($payload->end_date, fn($q) => $q->whereDate('created_at', '<=', $payload->end_date))
            ->when($payload->search, fn($q) => $q->where(fn($sub) => $sub
                ->where('notification_title', 'like', "%{$payload->search}%")
                ->orWhere('notification_msg', 'like', "%{$payload->search}%")
            ));

        $paginator = (clone $baseQuery)
            ->orderBy($sortBy, $sortOrder)
            ->orderBy('id', $sortOrder)
            ->cursorPaginate(
                perPage: $payload->per_page,
                columns: ['*'],
                cursorName: 'cursor',
                cursor: $payload->cursor
            );

        $stats = $payload->include_stats
            ? $this->getCombinedStatistics($payload, $baseQuery)
            : null;

        return [
            'data' => $paginator->items(),
            'meta' => $this->buildCursorMeta($paginator),
            'stats' => $stats,
        ];
    }

    private function buildCursorMeta(CursorPaginator $paginator): array
    {
        return [
            'per_page' => $paginator->perPage(),
            'next_cursor' => $paginator->nextCursor()?->encode(),
            'prev_cursor' => $paginator->previousCursor()?->encode(),
            'has_next_page' => $paginator->hasMorePages(),
            'has_prev_page' => !is_null($paginator->previousCursor()),
            'path' => $paginator->path(),
        ];
    }

    private function getCombinedStatistics(GetNotificationsPayload $payload, $filteredQuery): array
    {
        $stats = Notification::where('user_id', $payload->user_id)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread,
                SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) as read_count,
                SUM(CASE WHEN is_sent = 1 THEN 1 ELSE 0 END) as sent,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today
            ")
            ->first();

        $typeStats = Notification::where('user_id', $payload->user_id)
            ->select('notification_type', DB::raw('COUNT(*) as count'))
            ->groupBy('notification_type')
            ->pluck('count', 'notification_type')
            ->toArray();

        $filteredStats = null;
        if ($payload->include_stats_filtered) {
            $filteredStats = (clone $filteredQuery)
                ->selectRaw("
                    COUNT(*) as filtered_total,
                    SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as filtered_unread
                ")
                ->first();
        }

        return [
            'total' => (int) ($stats->total ?? 0),
            'unread' => (int) ($stats->unread ?? 0),
            'read' => (int) ($stats->read_count ?? 0),
            'sent' => (int) ($stats->sent ?? 0),
            'today' => (int) ($stats->today ?? 0),
            'by_type' => $typeStats,
            'filtered' => $filteredStats ? [
                'total' => (int) ($filteredStats->filtered_total ?? 0),
                'unread' => (int) ($filteredStats->filtered_unread ?? 0),
            ] : null,
        ];
    }
}
