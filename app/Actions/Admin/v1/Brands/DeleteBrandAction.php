<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Brands;

use App\Models\Brand;
use Illuminate\Support\Facades\DB;

final readonly class DeleteBrandAction
{
    public function handle(Brand $brand): bool
    {
        return DB::transaction(function () use ($brand) {
            // Detach all relationships first
            $brand->subCategories()->detach();
            
            // Soft delete the brand
            $deleted = $brand->delete();
            
            if ($deleted) {
                // Log the brand deletion
                activity()
                    ->performedOn($brand)
                    ->causedBy(auth()->user())
                    ->useLog('brand_deleted')
                    ->withProperties(['method' => 'brand_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has deleted the brand: ' . $brand->name);
            }
            return $deleted;
        });
    }
}
