<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionLead;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StoreReportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId,Request $request)
    {
        $validated = $request->validate([
            'inspection_section_id'  => ['required'],
            'inspection_field_id' => ['required'],
            'inspector_sub_group_id'  => ['required'],
        ]);
        $lead = InspectionLead::find($leadId);
        if ($lead){
            $report = CarInspectionService::inspectionReport($lead,$request);

            if (empty($report)) {
                return response()->json([
                    'message' => __('car inspection.v1.create.failure'),
                    'data' => [],
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            return response()->json([
                'message' => __('car inspection report created successfully'),
                'data' => $report,
            ], Response::HTTP_CREATED);
        }else{
            return response()->json([
                'message' => __('inspection lead not found'),
                'data' => [],
            ], Response::HTTP_NOT_FOUND);
        }

    }
}
