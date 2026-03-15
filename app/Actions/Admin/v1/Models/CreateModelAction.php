<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Models\VehicleModel;
use App\Http\Payloads\Admin\v1\Models\CreateModelPayload;
use App\Services\SortOrderService;

final readonly class CreateModelAction
{
    public function handle(CreateModelPayload $payload): VehicleModel
    {
        $model = VehicleModel::create(
            attributes: $payload->toArray(),
        );

        // Sync relationships
        if (! empty($payload->subCategoryIds)) {
            $model->subCategories()->sync($payload->subCategoryIds);
        }
        $result = SortOrderService::handleSortOrder(
            modelClass: VehicleModel::class,
            newSortOrder: $payload->sortOrder,
            currentSortOrder: $model->sort_order,
        );
        $model->sort_order = $result['newSortOrder'];
        $model->save();
        return $model->loadMissing(['year', 'make', 'subCategories']);
    }
}
