<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class DealerCityFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): Builder
    {
        // Accept either single id or comma-separated list
        $ids = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string) $value)));

        return $query->whereHas('city', function ($cq) use ($ids) {
            if (empty($ids)) {
                return;
            }
            
            $cq->whereIn('id', $ids);
        });
    }
}
