<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\SubCategories;

use App\Http\Payloads\Admin\v1\SubCategories\UpdateSubCategoryPayload;
use App\Models\SubCategory;

final readonly class UpdateSubCategoryAction
{
    public function execute(SubCategory $subCategory, UpdateSubCategoryPayload $data): SubCategory
    {
        // If sort order is being changed, handle the swap if needed
        if ($subCategory->sort_order !== $data->sortOrder) {
            $existingSubCategory = SubCategory::where('sort_order', $data->sortOrder)
                ->where('id', '!=', $subCategory->id)
                ->first();

            // If the new sort order is taken, swap with the existing record
            if ($existingSubCategory) {
                $existingSubCategory->update(['sort_order' => $subCategory->sort_order]);
            }
        }

        // Update the sub-category
        $subCategory->update([
            'name' => $data->name,
            'display_name' => $data->displayName,
            'description' => $data->description,
            'slug' => $data->slug,
            'icon' => $data->icon,
            'category_id' => $data->categoryId,
            'sort_order' => $data->sortOrder,
            'is_active' => $data->isActive,
            'is_default' => $data->isDefault,
        ]);

        activity()
            ->performedOn($subCategory)
            ->causedBy(auth()->user())
            ->useLog('sub_category_updated')
            ->withProperties(['method' => 'sub_category_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' has updated the subcategory ' . $subCategory->name);

        return $subCategory->fresh();
    }
}
