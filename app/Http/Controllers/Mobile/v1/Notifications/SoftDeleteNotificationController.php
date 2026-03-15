<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Notifications;

use App\Actions\Mobile\v1\Notification\SoftDeleteNotificationAction;
use App\Http\Requests\Mobile\v1\Notification\SoftDeleteNotificationRequest;
use Illuminate\Http\JsonResponse;
use Throwable;

final class SoftDeleteNotificationController
{
    public function __construct(
        private readonly SoftDeleteNotificationAction $softDeleteAction
    ) {}

    public function __invoke(SoftDeleteNotificationRequest $request): JsonResponse
    {
        try {
            $payload = $request->payload();
            $result = $this->softDeleteAction->handle($payload);

            return response()->json([
                'success' => true,
                'message' => count($payload->notification_ids) > 1 
                    ? 'Notifications soft deleted successfully.'
                    : 'Notification soft deleted successfully.',
                'data' => $result,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to soft delete notifications.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
