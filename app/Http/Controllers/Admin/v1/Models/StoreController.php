<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Http\Responses\Admin\v1\MessageResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\v1\Models\StoreRequest;
use App\Actions\Admin\v1\Models\CreateModelAction;
use App\Http\Resources\Admin\v1\Models\ModelResource;

final readonly class StoreController
{
    public function __construct(
        private CreateModelAction $createModel,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $model = $this->createModel->handle(
            payload: $request->payload(),
        );

        activity()
                ->performedOn($model)
                ->causedBy(auth()->user())
                ->useLog('model_created')
                ->withProperties(['method' => 'model_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' created model ' . $model->name);
        if (! $model) {
            return new MessageResponse(
                message: __('model.v1.create.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return response()->json([
            'message' => __('model.v1.create.success'),
            'data' => new ModelResource($model->loadMissing(['year', 'make', 'subCategories'])),
        ]);
    }
}
