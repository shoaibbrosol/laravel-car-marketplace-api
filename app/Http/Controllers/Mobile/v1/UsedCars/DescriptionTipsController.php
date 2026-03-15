<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\UsedCars;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class DescriptionTipsController extends BaseController
{
    public function __invoke(Request $request)
    {
        $client = app(\App\Http\Controllers\Client\v1\UsedCars\DescriptionTipsController::class);
        return $client($request);
    }
}
