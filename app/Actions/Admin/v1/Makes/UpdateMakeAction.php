<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Makes;

use App\Models\Make;

final readonly class UpdateMakeAction
{
    public function handle(Make $make, array $payload): bool
    {
        if ($make->sort_order !== $payload['sort_order']) {
            $existingMake = Make::where('sort_order', $payload['sort_order'])
                ->where('id', '!=', $make->id)
                ->first();
            // If the new sort order is taken, swap with the existing record
            if ($existingMake) {
                $existingMake->update(['sort_order' => $make->sort_order]);
            }
        }

        $updated = $make->update(collect($payload)
        ->except(['sub_category_ids'])->toArray());

        if (array_key_exists('sub_category_ids', $payload) && is_array($payload['sub_category_ids'])) {
            $make->subCategories()->sync($payload['sub_category_ids']);
        }

        return $updated;
    }
}
