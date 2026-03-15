<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionMedia;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScoreCalculationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId)
    {
        $result = CarInspectionService::calculateScore($leadId);

            return response()->json([
                'message' => __('car inspection score calculated successfully'),
                'data' => [],
            ], Response::HTTP_OK);
    }
}
