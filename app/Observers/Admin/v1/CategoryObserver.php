<?php

namespace App\Observers\Admin\v1;

use App\Enums\Admin\v1\CacheKey;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

final class CategoryObserver
{
    /**
     * Handle the Category "created" event.
     */
    public function created(Category $category): void
    {
        // $this->forgetCategorysForUser(
        //     id: $category->user_id
        // );

        $this->forgetCategory(
            // ulid: $category->user_id,
            ulid: 01,
        );
    }

    /**
     * Handle the Category "updated" event.
     */
    public function updated(Category $category): void
    {
        // $this->forgetCategorysForUser(
        //     id: $category->user_id
        // );

        $this->forgetCategory(
            // ulid: $category->user_id,
            ulid: 01,
        );
    }

    /**
     * Handle the Category "deleted" event.
     */
    public function deleted(Category $category): void
    {
        // $this->forgetCategorysForUser(
        //     id: $category->user_id
        // );

        $this->forgetCategory(
            // ulid: $category->user_id,
            ulid: 01,
        );
    }

    private function forgetCategoriesForUser(string $id): void
    {
        Cache::forget(
            key: CacheKey::Category->value . '_' . $id,
        );
    }

    private function forgetCategory(string $ulid): void
    {
        Cache::forget(
            key: CacheKey::Category->value . '_' . $ulid,
        );
    }
}
