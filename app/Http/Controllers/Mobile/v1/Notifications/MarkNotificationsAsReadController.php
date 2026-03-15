<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Notifications;

use App\Actions\Mobile\v1\Notification\MarkNotificationsAsReadAction;
use App\Http\Requests\Mobile\v1\Notification\MarkNotificationsAsReadRequest;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Throwable;

final class MarkNotificationsAsReadController
{
    public function __construct(
        private readonly MarkNotificationsAsReadAction $markAsReadAction
    ) {}

    public function __invoke(MarkNotificationsAsReadRequest $request, ?Notification $notification = null): JsonResponse
    {
        try {
            $payload = $request->payload($notification?->id);
            $result = $this->markAsReadAction->handle($payload);

            $responseData = [
                'success' => true,
                'message' => $result['is_single']
                    ? 'Notification marked as read successfully.'
                    : 'Notifications marked as read successfully.',
                'data' => $result,
            ];

            return response()->json($responseData);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $notification
                    ? 'Failed to mark notification as read.'
                    : 'Failed to mark notifications as read.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
