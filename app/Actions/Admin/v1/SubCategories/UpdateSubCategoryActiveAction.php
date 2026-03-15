<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\SubCategories;

use App\Models\SubCategory;

class UpdateSubCategoryActiveAction
{
    public function execute(SubCategory $subCategory, bool $isActive): bool
    {
        // return $subCategory->update(['is_active' => $isActive]);
        $updated = $subCategory->update(['is_active' => $isActive]);

        if ($updated) {
            
            activity()
                ->performedOn($subCategory)
                ->causedBy(auth()->user())
                ->useLog('sub_category_updated')
                ->withProperties(['method' => $isActive ? 'sub_category_activated' : 'sub_category_deactivated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has ' . ($isActive ? 'activated' : 'deactivated') . ' the subcategory "' . $subCategory->name . '".');
        }
        
        return $updated;
    }
}
