<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Departments;

use App\Models\Department;

class UpdateDepartmentActiveAction
{
    public function execute(Department $department, bool $isActive): bool
    {
        return $department->update(['is_active' => $isActive]);
    }
}
