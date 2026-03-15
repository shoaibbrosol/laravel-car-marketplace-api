<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Departments;

use App\Actions\Admin\v1\Departments\UpdateDepartmentActiveAction;
use App\Actions\Admin\v1\Departments\UpdateDepartmentDefaultAction;
use App\Http\Requests\Admin\v1\Departments\PatchActiveDefaultRequest;
use App\Models\Department;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

final readonly class PatchActiveDefaultController
{
    public function __construct(
        private UpdateDepartmentActiveAction $updateActiveAction,
        private UpdateDepartmentDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {

        $validated = $request->validated();
        $departmentIds = $validated['department_ids'];
        $action = $validated['action'];
        $success = true;

        foreach ($departmentIds as $departmentId) {
            $department = Department::findOrFail($departmentId);

            switch ($action) {
                case 'active':
                    $success = $this->updateActiveAction->execute($department, true);
                    break;
                case 'in-active':
                    $success = $this->updateActiveAction->execute($department, false);
                    break;
                case 'default':
                    $success = $this->updateDefaultAction->execute($department, true);
                    break;
                case 'not-default':
                    $success = $this->updateDefaultAction->execute($department, false);
                    break;
            }

            activity()
                ->performedOn($department)
                ->causedBy(auth()->user())
                ->useLog('department_updated')
                ->withProperties(['method' => 'department_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated the status of department ' . $department->name . ' to ' . $action);
            if (!$success) {
                break;
            }
        }

        if (!$success) {
            return new MessageResponse(
                message: __('department.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('department.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
