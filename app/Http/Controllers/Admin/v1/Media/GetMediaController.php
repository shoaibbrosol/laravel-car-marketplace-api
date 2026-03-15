<?php

namespace App\Http\Controllers\Admin\v1\Media;

use App\Actions\Admin\v1\Media\GetMediaAction;
use App\Http\Requests\Admin\v1\Media\GetMediaRequest;

final readonly class GetMediaController
{
    public function __construct(
        private GetMediaAction $getMediaAction,
    ) {}
    public function __invoke(GetMediaRequest $request)
    {
        try {
            $medias = $this->getMediaAction->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Media get successfully.',
                'data' => $medias,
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
