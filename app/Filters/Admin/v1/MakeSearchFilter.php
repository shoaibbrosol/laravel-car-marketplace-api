<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class MakeSearchFilter implements Filter
{
    /**
     * Apply the filter on makes by subcategory id(s)
     */
    public function __invoke(Builder $query, $value, string $property): Builder
    {
        return $query->where(function ($q) use ($value) {
            $q->where('name', 'like', "%{$value}%")
              ->orWhere('display_name', 'like', "%{$value}%")
              ->orWhere('description', 'like', "%{$value}%");
        });
    }
}
