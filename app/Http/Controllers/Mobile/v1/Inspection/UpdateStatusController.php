<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateStatusController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId,Request $request)
    {
        $validated = $request->validate([
            'status'  => ['required'],
        ]);
        $lead = CarInspectionService::updateStatus($leadId,$request);

        if (! $lead) {
            return response()->json([
                'message' => __('car inspection lead updated failure'),
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        return response()->json([
            'message' => __('car inspection lead updated successfully'),
            'data' => $lead,
        ],  Response::HTTP_OK);
    }
}
