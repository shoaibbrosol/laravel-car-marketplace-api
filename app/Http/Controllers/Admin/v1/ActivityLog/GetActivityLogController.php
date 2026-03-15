<?php

namespace App\Http\Controllers\Admin\v1\ActivityLog;

use App\Actions\Admin\v1\ActivityLog\GetActivityLogAction;
use App\Http\Requests\Admin\v1\ActivityLog\GetActivityLogRequest;
use App\Http\Resources\Admin\v1\ActivityLog\ActivityLogCursorCollection;

final readonly class GetActivityLogController
{
    public function __construct(
        private GetActivityLogAction $getLogAction,
    ) {}
    
    public function __invoke(GetActivityLogRequest $request)
    {
        try {
            $activityLogs = $this->getLogAction->handle(
                payload: $request->payload()
            );

            // Return cursor-paginated response
            return new ActivityLogCursorCollection($activityLogs);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}