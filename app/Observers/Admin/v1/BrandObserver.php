<?php

declare(strict_types=1);

namespace App\Observers\Admin\v1;

use App\Enums\Admin\v1\CacheKey;
use App\Models\Brand;
use Illuminate\Support\Facades\Cache;

final class BrandObserver
{
    /**
     * Handle the Brand "deleted" event.
     */
    public function deleted(Brand $brand): void
    {
        $this->forgetBrandCache($brand);
    }

    /**
     * Handle the Brand "restored" event.
     */
    public function restored(Brand $brand): void
    {
        $this->forgetBrandCache($brand);
    }

    /**
     * Handle the Brand "force deleted" event.
     */
    public function forceDeleted(Brand $brand): void
    {
        $this->forgetBrandCache($brand);
    }

    /**
     * Clear cache for the given brand
     */
    private function forgetBrandCache(Brand $brand): void
    {
        Cache::forget(CacheKey::Brand->value . '_' . $brand->ulid);
    }
}
