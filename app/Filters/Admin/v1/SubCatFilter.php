<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class SubCatFilter implements Filter
{
    /**
     * Apply the filter on makes by subcategory id(s)
     */
    public function __invoke(Builder $query, $value, string $property): void
    {
        // Ensure input is always an array of IDs
        $subCatIds = is_array($value) ? $value : [$value];

        // If valid IDs provided, filter using pivot relation
        if (!empty($subCatIds)) {
            $query->whereHas('subCategories', function ($q) use ($subCatIds) {
                $q->whereIn('sub_categories.id', $subCatIds); // directly use IDs
            });
        } else {
            // If no subcats, force empty result
            $query->whereRaw('1 = 0');
        }
    }
}
