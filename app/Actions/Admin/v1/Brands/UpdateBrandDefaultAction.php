<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Brands;

use App\Models\Brand;

class UpdateBrandDefaultAction
{
    public function execute(Brand $brand, bool $isDefault): bool
    {
        $updated = $brand->update(['is_default' => $isDefault]);
        if ($updated) {
            activity()
                ->performedOn($brand)
                ->causedBy(auth()->user())
                ->useLog('brand_updated')
                ->withProperties([
                    'method' => $isDefault ? 'brand_default_set' : 'brand_default_unset', 
                    'status' => 'success'
                ])
                ->log(auth()->user()->name . ' has ' . ($isDefault ? 'set' : 'unset') . ' the brand: "' . $brand->name . '" as default.');

        }
        return $updated;
    }
}
