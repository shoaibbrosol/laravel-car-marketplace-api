<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Brands;

use App\Models\Brand;

class UpdateBrandActiveAction
{
    public function execute(Brand $brand, bool $isActive): bool
    {
        $updated = $brand->update(['is_active' => $isActive]);

        if ($updated) {
            activity()
                ->performedOn($brand)
                ->causedBy(auth()->user())
                ->useLog('brand_updated')
                ->withProperties(['method' => $isActive ? 'brand_activated' : 'brand_deactivated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has ' . ($isActive ? 'activated' : 'deactivated') . ' the brand: "' . $brand->name . '".');

        }

        return $updated;
    }
}
