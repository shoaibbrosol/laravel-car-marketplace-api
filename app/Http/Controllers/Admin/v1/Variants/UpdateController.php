<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Actions\Admin\v1\Variants\UpdateVariantAction;
use App\Http\Requests\Admin\v1\Variants\UpdateRequest;
use App\Models\Variant;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

final readonly class UpdateController
{
    public function __construct(
        private UpdateVariantAction $updateVariant,
    ) {}

    public function __invoke(UpdateRequest $request, Variant $variant): JsonResponse
    {
        $variant = $this->updateVariant->handle(
            variant: $variant,
            payload: $request->payload(),
        );

        // Audit log
        $user = $request->user();
        Log::info(sprintf(
            '%s having %s updated variant %d:%s at %s',
            $user?->name ?? 'system',
            $user?->roles()->pluck('name')->implode(',') ?? '-',
            $variant->id,
            $variant->name,
            now()->toDateTimeString()
        ));

        return response()->json([
            'message' => 'Variant updated successfully.',
            'status' => Response::HTTP_NO_CONTENT,
        ], 200);
    }
}
