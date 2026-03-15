<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Department;
use Spatie\QueryBuilder\Filters\Filter;

class CategoryDepartmentFilter implements Filter
{
    /**
     * Apply the filter on Categpries by department name
     */
    public function __invoke(Builder $query, $value, string $property): void
    {
        // Ensure $value is an array
        $departmentIds = is_array($value) ? $value : [$value];

        // If valid IDs provided, filter using pivot relation
        if (!empty($departmentIds)) {
            $query->whereHas('department', function ($q) use ($departmentIds) {
                $q->whereIn('departments.id', $departmentIds); 
            });
        } else {
            // If no subcats, force empty result
            $query->whereRaw('1 = 0');
        }
    }
}
