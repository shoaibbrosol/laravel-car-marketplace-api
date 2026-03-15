<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Makes;

use App\Models\Make;

final readonly class CreateMakeAction
{
    public function handle(array $payload): Make
    { 
        // Check if the sort order is already taken
        $existingMake = Make::where('sort_order', $payload['sort_order'])->first();

        // If sort order is taken, increment the sort order of the existing record
        if ($existingMake) {
            $nextAvailableSortOrder = Make::max('sort_order') + 1;
            $existingMake->update(['sort_order' => $nextAvailableSortOrder]);
        }

        $make = Make::create(
            attributes: collect($payload)->except(['sub_category_ids'])->toArray(),
        );

        if (array_key_exists('sub_category_ids', $payload) && is_array($payload['sub_category_ids'])) {
            $make->subCategories()->sync($payload['sub_category_ids']);
        }

        return $make->loadMissing(['subCategories']);
    }
}
