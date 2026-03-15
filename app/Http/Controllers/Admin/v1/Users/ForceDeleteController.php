<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\Users\ForceDeleteUserAction;
use App\Http\Requests\Admin\v1\Users\ForceDeleteUserRequest;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteUserAction $forceDeleteUser,
    ) {}

    public function __invoke(ForceDeleteUserRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $deleted = $this->forceDeleteUser->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'User(s) permanently deleted successfully.',
            'data'    => $deleted,
        ]);
    }
}
