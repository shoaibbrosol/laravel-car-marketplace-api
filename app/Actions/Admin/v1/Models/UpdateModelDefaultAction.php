<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Models\VehicleModel;

final class UpdateModelDefaultAction
{
    public function execute(VehicleModel $model, bool $isDefault): bool
    {
        return $model->update(['is_default' => $isDefault]);
    }
}
