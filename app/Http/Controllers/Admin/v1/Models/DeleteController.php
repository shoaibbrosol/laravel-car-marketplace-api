<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Actions\Admin\v1\Models\DeleteModelAction;
use App\Http\Requests\Admin\v1\Models\DeleteRequest;
use App\Http\Resources\Admin\v1\Models\ModelResource;
use App\Models\VehicleModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final readonly class DeleteController
{
    public function __construct(
        private DeleteModelAction $deleteModel,
    ) {}

    public function __invoke(DeleteRequest $request): JsonResponse
    {
        $ids = $request->validated('model_ids');

        DB::transaction(function () use ($ids): void {
            $models = VehicleModel::whereIn('id', $ids)->get();
            foreach ($models as $model) {
                $this->deleteModel->handle($model);
                activity()
                ->performedOn($model)
                ->causedBy(auth()->user())
                ->useLog('model_deleted')
                ->withProperties(['method' => 'model_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' deleted model ' . $model->name);
            }
        });

        $deleted = VehicleModel::withTrashed()->whereIn('id', $ids)->get();

        return response()->json([
            'message' => 'Model(s) soft deleted successfully.',
            'data' => ModelResource::collection($deleted),
        ], Response::HTTP_OK);
    }
}
