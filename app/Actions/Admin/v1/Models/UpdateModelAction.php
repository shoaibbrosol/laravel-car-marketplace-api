<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Models\VehicleModel;
use App\Http\Payloads\Admin\v1\Models\UpdateModelPayload;

final readonly class UpdateModelAction
{
    /**
     * @param UpdateModelPayload $payload
     */
    public function handle(VehicleModel $model, UpdateModelPayload $payload): VehicleModel
    {
        // Update base attributes
        $model->fill($payload->toArray());
        $model->save();

        // Sync relations when provided
        if ($payload->subCategoryIds !== null) {
            $model->subCategories()->sync($payload->subCategoryIds);
        }

        return $model->loadMissing(['year', 'make', 'subCategories']);
    }
}
