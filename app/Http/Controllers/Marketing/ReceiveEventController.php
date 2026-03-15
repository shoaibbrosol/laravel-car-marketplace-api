<?php

namespace App\Http\Controllers\Marketing;

use App\Events\Marketing\FrontendEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use App\Events\Marketing\PageViewed;

class ReceiveEventController extends Controller
{
    /**
     * Accept event payloads from frontend and dispatch internal event.
     *
     * Expected POST body:
     * - event_name: string (required)
     * - page_url: string (required)
     * - payload: array (optional)
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event_name' => ['required', 'string'],
            'page_url' => ['required', 'string'],
            'payload' => ['sometimes', 'array'],
        ]);

        // Build payload: include page_url and any additional payload the frontend provides
        $payload = array_merge(['page_url' => $data['page_url']], $data['payload'] ?? []);

        //add custom events here
        //PageViewed::dispatch($data['page_url']);

        // Dispatch internal event — SendToMarketing listener will pick this up
        FrontendEvent::dispatch($data['event_name'], $payload, $data['page_url']);

        Log::info('Frontend marketing event received', ['event' => $data['event_name'], 'page_url' => $data['page_url']]);

        return response()->json(['status' => 'accepted'], 202);
    }
}
