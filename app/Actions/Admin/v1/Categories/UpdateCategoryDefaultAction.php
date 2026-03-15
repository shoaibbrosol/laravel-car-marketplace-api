<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Categories;

use App\Models\Category;

final class UpdateCategoryDefaultAction
{
    public function execute(Category $category, bool $isDefault): bool
    {
        return $category->update(['is_default' => $isDefault]);
    }
}
