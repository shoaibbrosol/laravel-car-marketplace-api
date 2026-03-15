<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class SubscriptionProductSearchFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): Builder
    {
        if (null === $value) {
            return $query;
        }

        $term = trim((string) $value);
        if ('' === $term) {
            return $query;
        }

        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';
        $isNumeric = ctype_digit($term);

        return $query->where(function (Builder $q) use ($isNumeric, $term, $like): void {
            if ($isNumeric) {
                $q->orWhere('id', (int) $term);
            }

            $q->orWhere('name', 'like', $like)
                ->orWhere('code', 'like', $like);
        });
    }
}
