<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Actions\Admin\v1\Models\UpdateModelActiveAction;
use App\Actions\Admin\v1\Models\UpdateModelDefaultAction;
use App\Http\Requests\Admin\v1\Models\PatchActiveDefaultRequest;
use App\Models\VehicleModel;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

final readonly class PatchActiveDefaultController
{
    public function __construct(
        private UpdateModelActiveAction $updateActiveAction,
        private UpdateModelDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {
        $validated = $request->validated();
        $modelIds = $validated['model_ids'];
        $action = $validated['action'];
        $success = true;

        foreach ($modelIds as $modelId) {
            $model = VehicleModel::findOrFail($modelId);

            switch ($action) {
                case 'active':
                    $success = $this->updateActiveAction->execute($model, true);
                    break;
                case 'in-active':
                    $success = $this->updateActiveAction->execute($model, false);
                    break;
                case 'default':
                    $success = $this->updateDefaultAction->execute($model, true);
                    break;
                case 'not-default':
                    $success = $this->updateDefaultAction->execute($model, false);
                    break;
            }

            activity()
                ->performedOn($model)
                ->causedBy(auth()->user())
                ->useLog('model_updated')
                ->withProperties(['method' => 'model_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated the status of model ' . $model->name . ' to ' . $action);
            if (!$success) {
                break;
            }
        }
        if (!$success) {
            return new MessageResponse(
                message: __('category.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('category.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
