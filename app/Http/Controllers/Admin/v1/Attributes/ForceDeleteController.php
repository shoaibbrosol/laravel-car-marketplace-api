<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\Attributes\ForceDeleteAttributeAction;
use App\Http\Requests\Admin\v1\Attributes\ForceDeleteRequest;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteAttributeAction $forceDeleteAttribute,
    ) {}

    public function __invoke(ForceDeleteRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $deleted = $this->forceDeleteAttribute->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'Attribute(s) permanently deleted successfully.',
            'data'    => $deleted,
        ]);
    }
}
