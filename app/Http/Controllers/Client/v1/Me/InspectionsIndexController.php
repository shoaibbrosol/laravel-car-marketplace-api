<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class InspectionsIndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Replace placeholder counts with real queries when the inspections model/entity is introduced.
        return response()->json([
            'data' => [],
            'counts' => [
                'active' => 0,
                'pending' => 0,
                'cancelled' => 0,
                'draft' => 0,
            ],
        ]);
    }
}
