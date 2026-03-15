<?php

declare(strict_types=1);

namespace App\Http\Controllers\General\v1;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;

final readonly class SyncSubscriptionsController
{
    public function __invoke(): JsonResponse
    {
        $exitCode = Artisan::call('subscriptions:sync');
        $output = Artisan::output();

        return response()->json([
            'message' => 0 === $exitCode ? 'Subscriptions synced successfully' : 'Subscriptions sync failed',
            'data' => [
                'exit_code' => $exitCode,
                'output' => $output,
            ],
        ], 0 === $exitCode ? 200 : 500);
    }
}
