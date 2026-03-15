<?php

namespace App\Http\Controllers\Admin\v1\Media;

use App\Actions\Admin\v1\Media\CreateMediaAction;
use App\Http\Requests\Admin\v1\Media\StoreMediaRequest;

final readonly class StoreController
{
    public function __construct(
        private CreateMediaAction $createMedia,
    ) {}
    public function __invoke(StoreMediaRequest $request)
    {
        try {
            $media = $this->createMedia->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Media created successfully.',
                'data' => $media,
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
