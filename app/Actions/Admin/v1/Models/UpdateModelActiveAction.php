<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Models\VehicleModel;

final class UpdateModelActiveAction
{
    public function execute(VehicleModel $model, bool $isActive): bool
    {
        return $model->update(['is_active' => $isActive]);
    }
}
