<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\SortOrderService;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 */
trait HasSortOrder
{
    protected static function bootHasSortOrder(): void
    {
        static::creating(function (Model $model) {
            if (! $model->sort_order) {
                $model->sort_order = static::max('sort_order') + 1;
                return;
            }

            $result = SortOrderService::handleSortOrder(
                modelClass: static::class,
                newSortOrder: $model->sort_order
            );
            
            $model->sort_order = $result['newSortOrder'];
        });

        static::updating(function (Model $model) {
            $originalSortOrder = $model->getOriginal('sort_order');
            $newSortOrder = $model->sort_order;
            
            // If sort order has changed, handle the sort order update
            if ($originalSortOrder !== $newSortOrder) {
                $result = SortOrderService::handleSortOrder(
                    modelClass: static::class,
                    newSortOrder: $newSortOrder,
                    currentSortOrder: $originalSortOrder
                );
                
                $model->sort_order = $result['newSortOrder'];
            }
        });

        static::deleting(function (Model $model) {
            // When deleting, shift all higher sort orders down by 1
            static::where('sort_order', '>', $model->sort_order)
                ->decrement('sort_order');
        });
    }
}
