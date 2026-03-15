<?php

namespace App\Http\Controllers\Client\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;

class ViewFaultOnlyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($leadId,Request $request)
    {
        $reports = CarInspectionService::viewFaultOnly($leadId);

        return $reports;
    }
}
