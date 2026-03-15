<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Me;

use App\Http\Controllers\Client\v1\Me\AuctionSheetsIndexController as ClientAuctionSheetsIndexController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class AuctionSheetsIndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        return app(ClientAuctionSheetsIndexController::class)($request);
    }
}
