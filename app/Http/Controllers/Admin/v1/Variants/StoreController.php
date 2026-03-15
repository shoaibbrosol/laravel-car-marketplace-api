<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Actions\Admin\v1\Variants\CreateVariantAction;
use App\Http\Requests\Admin\v1\Variants\StoreRequest;
use App\Models\VehicleModel;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final readonly class StoreController
{
    public function __construct(
        private CreateVariantAction $createVariant,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $variant = $this->createVariant->handle(
            payload: $request->payload(),
        );

        if (! $variant) {
            return response()->json([
                'message' => 'Failed to create variant.',
                'status' => Response::HTTP_INTERNAL_SERVER_ERROR,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Audit log
        $user = $request->user();
        $model = VehicleModel::query()->find($variant->model_id);
        Log::info(sprintf(
            '%s having %s created variant %s:%s under model %d:%s at %s',
            $user?->name ?? 'system',
            $user?->roles()->pluck('name')->implode(',') ?? '-',
            $variant->id,
            $variant->name,
            $variant->model_id,
            $model?->name ?? '-',
            now()->toDateTimeString()
        ));

        return response()->json([
            'message' => 'Variant created successfully.',
            'status' => 201,
            'data' => [
                'id' => $variant->id,
            ],
        ], 201);
    }
}
