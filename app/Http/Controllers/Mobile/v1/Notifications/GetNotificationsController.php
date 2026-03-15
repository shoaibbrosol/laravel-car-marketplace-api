<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Notifications;

use App\Actions\Mobile\v1\Notification\GetNotificationsAction;
use App\Http\Requests\Mobile\v1\Notification\GetNotificationsRequest;
use App\Http\Resources\Mobile\v1\Notification\NotificationCollection;
use Illuminate\Http\JsonResponse;
use Throwable;

/**
 * Controller for retrieving user notifications
 */
final class GetNotificationsController
{
    public function __construct(
        private readonly GetNotificationsAction $getNotifications
    ) {}

    public function __invoke(GetNotificationsRequest $request): JsonResponse
    {
        try {
            // Get notifications with cursor pagination & stats
            $result = $this->getNotifications->handle(
                $request->payload()
            );

            // Wrap data in collection
            $collection = new NotificationCollection(collect($result['data']));

            // Add meta: cursor info + stats
            $collection->withMeta([
                'cursor' => $result['meta'],
                'stats' => $result['stats'] ?? null,
            ]);

            return new JsonResponse($collection);

        } catch (Throwable $e) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Failed to retrieve notifications.',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'data' => [],
                'meta' => [],
            ], 500);
        }
    }
}
