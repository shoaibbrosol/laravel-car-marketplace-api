<?php

namespace App\Http\Controllers\Client\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionLead;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GetIncompleteLeadController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId,Request $request)
    {
        $lead = InspectionLead::where('uuid',$leadId)->first();

        if (! $lead) {
            return response()->json([
                'message' => __('Lead not found'),
                'data' => [],
            ], Response::HTTP_NOT_FOUND);
        }
        return response()->json([
            'message' => __('Lead data'),
            'data' => $lead,
        ], Response::HTTP_OK);
    }
}
