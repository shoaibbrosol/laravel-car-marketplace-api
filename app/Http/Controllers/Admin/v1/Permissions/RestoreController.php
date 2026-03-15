<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use Illuminate\Support\Facades\DB;
use App\Helpers\RestoreHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\Permissions\RestoreRequest;
use App\Models\Permission;
use App\Http\Resources\Admin\v1\Permissions\PermissionResource;
use App\Actions\Admin\v1\Permissions\RestorePermissionAction;

final readonly class RestoreController
{
    public function __construct(
        private RestorePermissionAction $restorePermission,
        ) {}
    public function __invoke(RestoreRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $deletedPermissions = $this->restorePermission->handle($payload);

        return response()->json([
            'success' => true,
            'message' => 'Permission(s) restored successfully.',
            'data'    => $deletedPermissions,
        ]);
    }
}
