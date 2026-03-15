<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;

class GetReportByLeadAndSetionsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId,Request $request)
    {
        $groupIds = $request->input('inspector_sub_group_ids', []); // [1,2,3]

        $reports = CarInspectionService::getReportsBySubGroups($leadId, $groupIds);

        return response()->json([
            'status' => true,
            'data' => $reports,
        ]);
    }
}
