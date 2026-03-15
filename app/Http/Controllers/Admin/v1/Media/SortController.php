<?php

namespace App\Http\Controllers\Admin\v1\Media;

use App\Actions\Admin\v1\Media\SortMediaAction;
use App\Http\Requests\Admin\v1\Media\SortMediaRequest;

final readonly class SortController
{
    public function __construct(
        private SortMediaAction $sortMedia,
    ) {}
    public function __invoke(SortMediaRequest $request)
    {
        try {
            $this->sortMedia->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Media sorted successfully.',
                'data' => null,
            ], 201);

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
