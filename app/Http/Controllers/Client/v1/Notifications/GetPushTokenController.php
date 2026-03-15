<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Notifications;

use App\Services\FirebaseNotificationService;
use Illuminate\Http\Request;

final class GetPushTokenController
{
    protected FirebaseNotificationService $notificationService;

    public function __construct(FirebaseNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function __invoke()
    {
        $tokenResult = $this->notificationService->getAccessToken();
        return response()->json($tokenResult);
    }
}
