<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubCategories;

use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;

final class ShowController
{
    public function __invoke(Request $request, SubCategory $SubCategory) : SubCategoryResource
    {
        $SubCategory->load(['category', 'medias']); 
        return new SubCategoryResource($SubCategory);

    }
}
