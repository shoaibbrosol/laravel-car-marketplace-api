<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionLead;
use App\Models\InspectionMedia;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeleteReportMediaController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($id)
    {
        $media = InspectionMedia::find($id);
        if ($media){
            $result = CarInspectionService::deleteInspectionMedia($media);

            if (empty($result)) {
                return response()->json([
                    'message' => __('car inspection media deletion fail'),
                    'data' => [],
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            return response()->json([
                'message' => __('car inspection media deleted successfully'),
                'data' => [],
            ], Response::HTTP_OK);
        }else{
            return response()->json([
                'message' => __('inspection lead not found'),
                'data' => [],
            ], Response::HTTP_NOT_FOUND);
        }
    }
}
