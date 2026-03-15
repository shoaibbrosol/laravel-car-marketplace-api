<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Actions\Admin\v1\Models\RestoreModelAction;
use App\Http\Requests\Admin\v1\Models\RestoreRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class RestoreController
{
    public function __construct(
        private RestoreModelAction $restoreModel,
    ) {}

    public function __invoke(RestoreRequest $request): JsonResponse
    {
        $ids = $request->validated('model_ids');
        $count = $this->restoreModel->handle($ids);

        return response()->json([
            'message' => 'Model(s) restored successfully.',
            'count' => $count,
        ], Response::HTTP_OK);
    }
}
