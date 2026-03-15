<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Http\Payloads\Admin\v1\Models\BulkUpdateModelsPayload;
use App\Models\VehicleModel;

final readonly class BulkUpdateModelsAction
{
    public function handle(BulkUpdateModelsPayload $payload): int
    {
        $ids = $payload->modelIds;
        $data = $payload->data;

        if (empty($ids) || empty($data)) {
            return 0;
        }

        $models = VehicleModel::whereIn('id', $ids)->update($data);
        return $models;
    }
}
