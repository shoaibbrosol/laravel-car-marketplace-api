<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\UsedCars;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class FiltersController extends BaseController
{
    public function __invoke(Request $request)
    {
        $client = new \App\Http\Controllers\Client\v1\UsedCars\FiltersController();
        return $client($request);
    }
}
