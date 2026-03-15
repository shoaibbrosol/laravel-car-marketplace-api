<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;

class GetInspectorReportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId)
    {

        $reports = CarInspectionService::getInspectorReport($leadId);

        return response()->json([
            'status' => true,
            'data' => $reports,
        ]);
    }
}
