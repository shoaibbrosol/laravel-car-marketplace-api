<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Models;

use App\Models\VehicleModel;

final readonly class RestoreModelAction
{
    /**
     * @param array<int> $ids
     * @return int number of restored records
     */
    public function handle(array $ids): int
    {
        $models = VehicleModel::onlyTrashed()->whereIn('id', $ids)->restore();
        activity()
                ->performedOn($models)
                ->causedBy(auth()->user())
                ->useLog('model_restored')
                ->withProperties(['method' => 'model_restored', 'status' => 'success'])
                ->log(auth()->user()->name . ' restored model ' . $models->name);
        return $models;
    }
}
