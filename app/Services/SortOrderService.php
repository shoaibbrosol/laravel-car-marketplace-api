<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SortOrderService
{
    /**
     * Handle sort order when creating/updating a model
     * 
     * @param string $modelClass The model class name (e.g., User::class)
     * @param int $newSortOrder The new sort order being assigned
     * @param int|null $currentSortOrder Current sort order (for updates, null for new records)
     * @return array [newSortOrder, affectedIds] The final sort order to use and affected record IDs
     */
    public static function handleSortOrder(string $modelClass, int $newSortOrder, ?int $currentSortOrder = null): array
    {
        return DB::transaction(function () use ($modelClass, $newSortOrder, $currentSortOrder) {
            $query = $modelClass::query();
            
            // If this is an update and sort order isn't changing, return early
            if ($currentSortOrder !== null && $currentSortOrder === $newSortOrder) {
                return [
                    'newSortOrder' => $newSortOrder,
                    'affectedIds' => []
                ];
            }
            
            // Get the maximum sort order in the table
            $maxSortOrder = (clone $query)->max('sort_order') ?? 0;
            
            // If new sort order is greater than max, just use max + 1
            if ($newSortOrder > $maxSortOrder) {
                return [
                    'newSortOrder' => $maxSortOrder + 1,
                    'affectedIds' => []
                ];
            }
            
            // If this is an update and we're moving to a lower sort order
            if ($currentSortOrder !== null && $newSortOrder < $currentSortOrder) {
                // Shift records between new and current sort order up by 1
                $affected = (clone $query)
                    ->where('sort_order', '>=', $newSortOrder)
                    ->where('sort_order', '<', $currentSortOrder)
                    ->increment('sort_order');
                    
                return [
                    'newSortOrder' => $newSortOrder,
                    'affectedIds' => $affected
                ];
            }
            
            // If this is an update and we're moving to a higher sort order
            if ($currentSortOrder !== null && $newSortOrder > $currentSortOrder) {
                // Shift records between current and new sort order down by 1
                $affected = (clone $query)
                    ->where('sort_order', '>', $currentSortOrder)
                    ->where('sort_order', '<=', $newSortOrder)
                    ->decrement('sort_order');
                    
                return [
                    'newSortOrder' => $newSortOrder,
                    'affectedIds' => $affected
                ];
            }
            
            // For new records, shift all records with sort_order >= newSortOrder up by 1
            $affected = (clone $query)
                ->where('sort_order', '>=', $newSortOrder)
                ->increment('sort_order');
                
            return [
                'newSortOrder' => $newSortOrder,
                'affectedIds' => $affected
            ];
        });
    }
}
