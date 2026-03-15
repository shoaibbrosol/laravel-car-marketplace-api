<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\Permissions\ForceDeleteAction;
use App\Http\Requests\Admin\v1\Permissions\ForceDeleteRequest;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteAction $forceDeleteRole,
    ) {}

    public function __invoke(ForceDeleteRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $deleted = $this->forceDeleteRole->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'Roles(s) permanently deleted successfully.',
            'data'    => $deleted,
        ]);
    }
}
