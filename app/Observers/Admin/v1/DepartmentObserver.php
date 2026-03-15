<?php

namespace App\Observers\Admin\v1;

use App\Enums\Admin\v1\CacheKey;
use App\Models\Department;
use Illuminate\Support\Facades\Cache;

class DepartmentObserver
{
    /**
     * Handle the Department "created" event.
     */
    public function created(Department $department): void
    {
        // $this->forgetDepartmentsForUser(
        //     id: $category->user_id
        // );

        $this->forgetCategories(
            // ulid: $category->user_id,
            ulid: 01,
        );
    }

    /**
     * Handle the Department "updated" event.
     */
    public function updated(Department $department): void
    {
        // $this->forgetCategorysForUser(
        //     id: $category->user_id
        // );

        $this->forgetCategories(
            // ulid: $category->user_id,
            ulid: 01,
        );
    }

    /**
     * Handle the Department "deleted" event.
     */
    public function deleted(Department $department): void
    {
        //
    }

    /**
     * Handle the Department "restored" event.
     */
    public function restored(Department $department): void
    {
        //
    }

    /**
     * Handle the Department "force deleted" event.
     */
    public function forceDeleted(Department $department): void
    {
        //
    }

    private function forgetDeparmentsForUser(string $id): void
    {
        Cache::forget(
            key: CacheKey::Department->value . '_' . $id,
        );
    }

    private function forgetCategories(string $ulid): void
    {
        Cache::forget(
            key: CacheKey::Department->value . '_' . $ulid,
        );
    }
}
