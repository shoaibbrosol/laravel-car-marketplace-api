<?php

namespace App\Http\Controllers\Admin\v1\Media;

use App\Actions\Admin\v1\Media\DeleteMediaAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\v1\Media\DeleteMediaRequest;
use Illuminate\Http\Request;

class DeleteMediaController extends Controller
{
    public function __construct(
        private DeleteMediaAction $deleteMedia,
    ) {}
    public function __invoke(DeleteMediaRequest $request)
    {
        try {
            $media = $this->deleteMedia->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Media deleted successfully.',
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
