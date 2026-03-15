<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Actions\Admin\v1\Models\UpdateModelAction;
use App\Http\Requests\Admin\v1\Models\UpdateRequest;
use App\Http\Resources\Admin\v1\Models\ModelResource;
use App\Models\VehicleModel;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(
        private UpdateModelAction $updateModel,
    ) {}

    public function __invoke(UpdateRequest $request, VehicleModel $model): JsonResponse
    {
        $model = $this->updateModel->handle(
            model: $model,
            payload: $request->payload(),
        );

        activity()
                ->performedOn($model)
                ->causedBy(auth()->user())
                ->useLog('model_updated')
                ->withProperties(['method' => 'model_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated model ' . $model->name);
        return response()->json([
            'message' => __('model.v1.update.success'),
            'data' => new ModelResource($model->loadMissing(['year', 'make', 'subCategories', 'medias'])),
        ], Response::HTTP_ACCEPTED);
    }
}
