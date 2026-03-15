<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Notifications;

use App\Actions\Client\v1\Notification\SendPushToDeviceAction;
use App\Http\Requests\Client\v1\Notification\SendPushToDeviceRequest;
use Throwable;

final class SendPushToDeviceController
{
    public function __construct(
        private readonly SendPushToDeviceAction $sendPushToDevice
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(SendPushToDeviceRequest $request)
    {
        try {
            $job = $this->sendPushToDevice->handle(
                $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Notification dispatched successfully.',
                'data' => $job,
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to dispatch notification.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
