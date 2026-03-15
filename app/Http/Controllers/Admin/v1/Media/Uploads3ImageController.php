<?php

namespace App\Http\Controllers\Admin\v1\Media;

use App\Actions\Admin\v1\Media\Uploads3ImageAction;
use App\Http\Requests\Admin\v1\Media\Uploads3ImagesRequest;

final readonly class Uploads3ImageController
{
    public function __construct(
        private Uploads3ImageAction $uploads3Image,
    ) {}
    public function __invoke(Uploads3ImagesRequest $request)
    {
        try {
            $this->uploads3Image->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Media uploaded to S3 successfully.',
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
