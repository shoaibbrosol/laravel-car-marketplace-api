<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\Brands\ForceDeleteAction;
use App\Http\Requests\Admin\v1\Brands\ForceDeleteRequest;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteAction $forceDeleteBrand,
    ) {}

    public function __invoke(ForceDeleteRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $deleted = $this->forceDeleteBrand->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'Brand(s) permanently deleted successfully.',
            'data'    => $deleted,
        ]);
    }
}
