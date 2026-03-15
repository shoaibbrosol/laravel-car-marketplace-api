<?php

namespace App\Http\Controllers\Admin\v1\Payments\Quota;

use App\Actions\Admin\v1\Quota\CreateQuotaAction;
use App\Http\Requests\Admin\v1\Quota\StoreRequest;

final readonly class StoreController
{
    public function __construct(
        private CreateQuotaAction $createQuota,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        try {
            $quota = $this->createQuota->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Quota created successfully.',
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
