<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class OrderSearchFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): Builder
    {
        $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
        if ($val === '') {
            return $query;
        }

        $like = '%' . str_replace('%', '\\%', $val) . '%';

        return $query->where(function (Builder $q) use ($like): void {
            $q->where('order_number', 'like', $like)
                ->orWhereHas('customer', function (Builder $c) use ($like): void {
                    $c->where('phone_number', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('name', 'like', $like);
                });
        });
    }
}
