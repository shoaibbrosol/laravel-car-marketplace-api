<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Models\VehicleModel;

final readonly class DeleteModelAction
{
    public function handle(VehicleModel $model): bool
    {
        return (bool) $model->delete();
    }
}
