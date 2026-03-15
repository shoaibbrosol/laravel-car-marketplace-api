<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\SubCategories;

use App\Http\Payloads\Admin\v1\SubCategories\CreateSubCategoryPayload;
use App\Models\SubCategory;

final readonly class CreateSubCategoryAction
{
    public function execute(CreateSubCategoryPayload $payload): SubCategory
    {
        // Check if the sort order is already taken
        $existingSubCategory = SubCategory::where('sort_order', $payload->sortOrder)->first();

        // If sort order is taken, increment the sort order of the existing record
        if ($existingSubCategory) {
            $nextAvailableSortOrder = SubCategory::max('sort_order') + 1;
            $existingSubCategory->update(['sort_order' => $nextAvailableSortOrder]);
        }

        // Create the new sub-category with explicit type casting
        $subCategory = SubCategory::create([
            'name' => (string)$payload->name,
            'display_name' => (string)($payload->displayName ?? $payload->name),
            'description' => $payload->description ? (string)$payload->description : null,
            'slug' => (string)$payload->slug,
            'icon' => $payload->icon ? (string)$payload->icon : null,
            'category_id' => (string)$payload->categoryId,
            'sort_order' => (int)$payload->sortOrder,
            'is_active' => (bool)$payload->is_active,
            'is_default' => (bool)$payload->isDefault,
        ]);

        activity()
            ->performedOn($subCategory)
            ->causedBy(auth()->user())
            ->useLog('sub_category_created')
            ->withProperties(['method' => 'sub_category_created', 'status' => 'success'])
            ->log(auth()->user()->name . ' has created the subcategory ' . $subCategory->name);
        return $subCategory;
    }
}
