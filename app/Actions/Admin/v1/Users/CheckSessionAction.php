<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Services\Admin\v1\Sanctum\DeviceTokenService;
use Illuminate\Http\Request;

final readonly class CheckSessionAction
{
    public function __construct(
        private DeviceTokenService $deviceTokenService,
    ) {}

    public function handle(Request $request): array
    {
        return $this->deviceTokenService->checkToken($request);
    }
}
