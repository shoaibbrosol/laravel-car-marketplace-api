<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Brands;

use App\Models\Brand;
use Illuminate\Support\Facades\DB;

final readonly class CreateBrandAction
{
    public function handle(array $payload): Brand
    {
        // Check if the sort order is already taken
        $existingBrand = Brand::where('sort_order', $payload['sort_order'])->first();

        // If sort order is taken, increment the sort order of the existing record
        if ($existingBrand) {
            $nextAvailableSortOrder = Brand::max('sort_order') + 1;
            $existingBrand->update(['sort_order' => $nextAvailableSortOrder]);
        }

        return DB::transaction(function () use ($payload) {
            $subCategoryIds = $payload['sub_category_ids'] ?? [];
            
            // Remove sub_category_ids from the payload to avoid mass assignment issues
            unset($payload['sub_category_ids']);
            
            // Create the brand
            $brand = Brand::create($payload);
            
            activity()
                ->performedOn($brand)
                ->causedBy(auth()->user())
                ->useLog('brand_created')
                ->withProperties(['method' => 'brand_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' has created a new brand: ' . $brand->name);
            
            // Attach subcategories if any
            if (!empty($subCategoryIds)) {
                $brand->subCategories()->sync($subCategoryIds);
            }
            
            return $brand->load('subCategories');
        });
    }
}
