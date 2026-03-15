<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use App\Actions\Admin\v1\Roles\UpdateRoleActiveAction;
use App\Actions\Admin\v1\Roles\UpdateRoleDefaultAction;
use App\Http\Requests\Admin\v1\Roles\PatchActivetRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use App\Models\Role;

final readonly class PatchActiveDefaultController
{
    public function __construct(
        private UpdateRoleActiveAction $updateActiveAction,
        private UpdateRoleDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActivetRequest $request): Response|Responsable
    {
        try {
            $validated = $request->validated();
            $roleIds = $validated['role_id'];
            $action = $validated['action'];
            $success = true;

            foreach ($roleIds as $roleId) {
                $role = Role::findOrFail($roleId);
                
                switch ($action) {
                    case 'active':
                        $success = $this->updateActiveAction->execute($role, true);
                        break;
                    case 'in-active':
                        $success = $this->updateActiveAction->execute($role, false);
                        break;
                    case 'default':
                        $success = $this->updateDefaultAction->execute($role, true);
                        break;
                    case 'not-default':
                        $success = $this->updateDefaultAction->execute($role, false);
                        break;
                }

                if (!$success) {
                    break;
                }
            }

            if (!$success) {
                return new MessageResponse(
                    message: __('role.v1.update.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }

            return new MessageResponse(
                message: __('role.v1.update.success'),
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
                'message' => 'Unable to found role(s). Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
