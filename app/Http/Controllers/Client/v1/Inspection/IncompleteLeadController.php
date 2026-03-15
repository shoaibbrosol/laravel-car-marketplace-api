<?php

namespace App\Http\Controllers\Client\v1\Inspection;

use App\Events\Marketing\CarInspectionServiceUserDetails;
use App\Http\Controllers\Controller;
use App\Services\CarInspectionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IncompleteLeadController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'full_name'  => ['required','string'],
            'phone' => ['required','string'], // you can change to regex if needed
            'location' => ['sometimes','nullable','string'],
        ]);
        $lead = CarInspectionService::incompleteLead($request);

        if (! $lead) {
            return response()->json([
                'message' => __('car inspection.v1.create.failure'),
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Dispatch marketing event on success
        CarInspectionServiceUserDetails::dispatch(
            $validated['full_name'],
            $validated['location'] ?? $request->input('location'),
            $validated['phone'],
        );

        return response()->json([
            'message' => __('car inspection.v1.create.success'),
            'data' => $lead,
        ], Response::HTTP_CREATED);
    }
}
