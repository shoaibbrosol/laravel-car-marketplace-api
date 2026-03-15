<?php

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Actions\Admin\v1\Permissions\UpdatePermissionActiveAction;
use App\Actions\Admin\v1\Permissions\UpdatePermissionDefaultAction;
use App\Http\Controllers\Controller;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Requests\Admin\v1\Permissions\PatchActivetRequest;
use App\Models\Permission;
use Illuminate\Http\Request;

final readonly class PatchActiveDefaultController 
{
    public function __construct(
        private UpdatePermissionActiveAction $updateActiveAction,
        private UpdatePermissionDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActivetRequest $request): Response|Responsable
    {
        try {
            $validated = $request->validated();
            $permissionIds = $validated['permission_id'];
            $action = $validated['action'];
            $success = true;

            foreach ($permissionIds as $permissionId) {
                $permission = Permission::findOrFail($permissionId);
                
                switch ($action) {
                    case 'active':
                        $success = $this->updateActiveAction->execute($permission, true);
                        break;
                    case 'in-active':
                        $success = $this->updateActiveAction->execute($permission, false);
                        break;
                    case 'default':
                        $success = $this->updateDefaultAction->execute($permission, true);
                        break;
                    case 'not-default':
                        $success = $this->updateDefaultAction->execute($permission, false);
                        break;
                }

                if (!$success) {
                    break;
                }
            }

            if (!$success) {
                return new MessageResponse(
                    message: __('permission.v1.update.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }

            return new MessageResponse(
                message: __('permission.v1.update.success'),
                status: Response::HTTP_ACCEPTED,
            );

        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data'  => [],
                'last_page' => 0,
                'total' => 0,
            ], 403); // AF-3
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to found permission(s). Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
