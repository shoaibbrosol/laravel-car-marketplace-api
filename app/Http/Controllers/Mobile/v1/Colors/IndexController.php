<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Colors;

use App\Http\Controllers\Client\v1\Colors\IndexController as ClientIndexController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        return app(ClientIndexController::class)($request);
    }
}
