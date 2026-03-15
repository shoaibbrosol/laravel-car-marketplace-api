<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\UsedCars;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class ShowController extends BaseController
{
    public function __invoke(Request $request, string $slugOrId)
    {
        // Delegate to Client AdDetailController to return the rich Ad Detail payload
        $client = new \App\Http\Controllers\Client\v1\UsedCars\AdDetailController();
        return $client($request, $slugOrId);
    }
}
