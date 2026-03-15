<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Notifications;

use App\Actions\Mobile\v1\Notification\MarkNotificationsAsUnReadAction;
use App\Http\Requests\Mobile\v1\Notification\MarkNotificationsAsUnReadRequest;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Throwable;

final class MarkNotificationsAsUnReadController
{
    public function __construct(
        private readonly MarkNotificationsAsUnReadAction $markAsUnReadAction
    ) {}

    public function __invoke(MarkNotificationsAsUnReadRequest $request, ?Notification $notification = null): JsonResponse
    {
        try {
            $payload = $request->payload($notification?->id);
            $result = $this->markAsUnReadAction->handle($payload);
            $responseData = [
                'success' => true,
                'message' => $result['is_single']
                    ? 'Notification marked as unread successfully.'
                    : 'Notifications marked as unread successfully.',
                'data' => $result,
            ];

            return response()->json($responseData);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $notification
                    ? 'Failed to mark notification as unread.'
                    : 'Failed to mark notifications as unread.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
