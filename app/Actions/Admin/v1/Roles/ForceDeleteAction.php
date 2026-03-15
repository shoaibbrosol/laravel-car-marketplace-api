<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Roles;

use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Http\Payloads\Admin\v1\Roles\DeleteRolePayload;

final readonly class ForceDeleteAction
{
    /**
     * @return array<int>|null IDs of Roles that were force deleted
     */
    public function handle(DeleteRolePayload $payload): ?array
    {
        $deleted = collect();

        foreach ((array)$payload->role_id as $id) {
            $role = Role::withTrashed()->find($id);

            if (!$role) {
                continue;
            }

            DB::transaction(function () use ($role, &$deleted, $id) {
                // Cascade force delete soft-deletable relations first if declared
                $relations = method_exists($role, 'getAutoDeleteRelations')
                    ? $role->getAutoDeleteRelations()
                    : [];

                foreach ($relations as $relation) {
                    if (method_exists($role, $relation)) {
                        $relatedQuery = $role->{$relation}()->withTrashed();
                        $relatedQuery->get()->each(function ($relModel) {
                            if (method_exists($relModel, 'forceDelete')) {
                                $relModel->forceDelete();
                            }
                        });
                    }
                }

                // Finally force delete the role itself
                $role->forceDelete();
                $deleted->push($id);

                activity()
                    ->performedOn($role)
                    ->causedBy(auth()->user())
                    ->useLog('role_forece_deleted')
                    ->withProperties(['method' => 'role_forece_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has permanently deleted the role: ' . $role->name);
                    
            });
        }

        if ($deleted->isEmpty()) {
            return null;
        }

        return $deleted->all();
    }
}
