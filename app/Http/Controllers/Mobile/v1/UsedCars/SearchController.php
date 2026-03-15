<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\UsedCars;

use App\Http\Controllers\Client\v1\UsedCars\SearchController as ClientSearchController;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class SearchController extends BaseController
{
    public function __invoke(Request $request)
    {
        return app(ClientSearchController::class)($request);
    }
}
