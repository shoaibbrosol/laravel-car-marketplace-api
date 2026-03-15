<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use Illuminate\Http\JsonResponse;
use App\Http\Resources\Admin\v1\Promotions\PromotionResource;
use App\Actions\Admin\v1\Promotions\RestorePromotionAction;
use App\Http\Requests\Admin\v1\Promotions\RestorePromotionRequest;

final readonly class RestorePromotionController
{
    private RestorePromotionAction $restorePromotionAction;

    public function __construct(RestorePromotionAction $restorePromotionAction)
    {
        $this->restorePromotionAction = $restorePromotionAction;
    }

    public function __invoke(RestorePromotionRequest $request): JsonResponse
    {
        $promotionIds = $request->getPromotionIds();

        if (empty($promotionIds)) {
            return response()->json([
                'message' => 'No promotion IDs provided.'
            ], 400);
        }

        $restoredPromotions = $this->restorePromotionAction->handle($promotionIds);

        return response()->json([
            'message' => count($restoredPromotions) > 1
                ? 'Promotions and related models restored successfully.'
                : 'Promotion and related models restored successfully.',
            'data' => PromotionResource::collection(collect($restoredPromotions)),
        ]);
    }
}
