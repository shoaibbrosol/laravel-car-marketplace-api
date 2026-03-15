<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\Attributes\RestoreAttributeAction;
use App\Http\Requests\Admin\v1\Attributes\RestoreRequest;

final readonly class RestoreController
{
    public function __construct(
        private RestoreAttributeAction $restoreAttribute,
    ) {}

    public function __invoke(RestoreRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $restored = $this->restoreAttribute->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'Attribute(s) restored successfully.',
            'data'    => $restored,
        ]);
    }
}
