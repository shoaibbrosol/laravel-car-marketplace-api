<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Actions\Admin\v1\Models\ForceDeleteModelAction;
use App\Http\Requests\Admin\v1\Models\ForceDeleteRequest;
use App\Models\VehicleModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final readonly class ForceDeleteController
{
    public function __construct(
        private ForceDeleteModelAction $forceDeleteModel,
    ) {}

    public function __invoke(ForceDeleteRequest $request): JsonResponse
    {
        $ids = $request->validated('model_ids');

        DB::transaction(function () use ($ids): void {
            $models = VehicleModel::withTrashed()->whereIn('id', $ids)->get();
            foreach ($models as $model) {
                $this->forceDeleteModel->handle($model);
                activity()
                ->performedOn($model)
                ->causedBy(auth()->user())
                ->useLog('model_force_deleted')
                ->withProperties(['method' => 'model_force_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' force deleted model ' . $model->name);
            }
        });

        return response()->json([
            'message' => 'Model(s) permanently deleted successfully.',
            'count' => count($ids),
        ], Response::HTTP_OK);
    }
}
