<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LeadCommentsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($id,Request $request)
    {
        $validated = $request->validate([
            'comments'  => ['required','string'],
        ]);
        $lead = CarInspectionService::addcomments($id,$request);

        if (! $lead) {
            return response()->json([
                'message' => __('car inspection lead updated failure'),
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        return response()->json([
            'message' => __('car inspection lead updated successfully'),
            'data' => $lead,
        ],  Response::HTTP_CREATED);
    }
}
