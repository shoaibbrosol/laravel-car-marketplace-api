<?php

namespace App\Http\Controllers\Client\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;

class GetInspectionReportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId)
    {
        $reports = CarInspectionService::getInspectionReport($leadId);

        return response()->json([
            'status' => true,
            'data' => $reports,
        ]);
    }
}
