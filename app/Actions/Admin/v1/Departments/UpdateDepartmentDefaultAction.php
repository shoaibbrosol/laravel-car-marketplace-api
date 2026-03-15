<?php
declare(strict_types=1);

namespace App\Actions\Admin\v1\Departments;

use App\Models\Department;

class UpdateDepartmentDefaultAction
{
    public function execute(Department $department, bool $isDefault): bool
    {
        return $department->update(['is_default' => $isDefault]);
    }
}
