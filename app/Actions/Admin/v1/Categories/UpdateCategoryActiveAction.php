<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Categories;

use App\Models\Category;

final class UpdateCategoryActiveAction
{
    public function execute(Category $category, bool $isActive): bool
    {
        return $category->update(['is_active' => $isActive]);
    }
}
