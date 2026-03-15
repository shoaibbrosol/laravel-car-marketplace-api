<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Brands;

use App\Models\Brand;

final readonly class UpdateBrandAction
{
    public function handle(Brand $brand, array $payload): bool
    {
        if ($brand->sort_order !== $payload['sort_order']) {
            $existingBrand = Brand::where('sort_order', $payload['sort_order'])
                ->where('id', '!=', $brand->id)
                ->first();

            // If the new sort order is taken, swap with the existing record
            if ($existingBrand) {
                $existingBrand->update(['sort_order' => $brand->sort_order]);
            }
        }
        $updated = $brand->update($payload);

        
        if ($updated) {
            activity()
                ->performedOn($brand)
                ->causedBy(auth()->user())
                ->useLog('brand_updated')
                ->withProperties(['method' => 'brand_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has updated the brand: ' . $brand->name);
        }

        return $updated;
    }
}
