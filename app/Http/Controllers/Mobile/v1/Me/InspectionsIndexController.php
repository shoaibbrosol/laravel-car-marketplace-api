<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Me;

use App\Http\Controllers\Client\v1\Me\InspectionsIndexController as ClientInspectionsIndexController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class InspectionsIndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        return app(ClientInspectionsIndexController::class)($request);
    }
}
