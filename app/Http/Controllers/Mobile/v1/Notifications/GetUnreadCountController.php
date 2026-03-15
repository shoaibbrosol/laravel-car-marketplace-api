<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Notifications;

use App\Actions\Mobile\v1\Notification\GetUnreadCountAction;
use App\Http\Requests\Mobile\v1\Notification\GetUnreadCountRequest;
use Throwable;

final class GetUnreadCountController
{
    public function __construct(
        private readonly GetUnreadCountAction $getUnreadCount
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(GetUnreadCountRequest $request)
    {
        try {
            $count = $this->getUnreadCount->handle(
                $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Unread count retrieved successfully.',
                'data' => [
                    'unread_count' => $count,
                ]
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve unread count.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}