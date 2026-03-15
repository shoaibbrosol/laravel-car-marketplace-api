<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\SubCategories;

use App\Models\SubCategory;

class UpdateSubCategoryDefaultAction
{
    public function execute(SubCategory $subCategory, bool $isDefault): bool
    {
        $updated = $subCategory->update(['is_default' => $isDefault]);
        
        if ($updated) {
            
            activity()
                ->performedOn($subCategory)
                ->causedBy(auth()->user())
                ->useLog('sub_category_updated')
                ->withProperties(['method' => $isDefault ? 'sub_category_default_set' : 'sub_category_default_unset', 'status' => 'success'])
                ->log(auth()->user()->name . ' ' . ($isDefault ? 'set as default' : 'unset as default') . ' the subcategory: ' . $subCategory->name);
        }

        return $updated;
    }
}
