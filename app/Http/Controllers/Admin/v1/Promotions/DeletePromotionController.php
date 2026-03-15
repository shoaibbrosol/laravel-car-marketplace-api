<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Admin\v1\Promotions\PromotionResource;
use App\Actions\Admin\v1\Promotions\DeletePromotionAction;
use App\Http\Requests\Admin\v1\Promotions\DeletePromotionRequest;

final class DeletePromotionController extends Controller
{
    private DeletePromotionAction $deletePromotionAction;

    public function __construct(DeletePromotionAction $deletePromotionAction)
    {
        $this->deletePromotionAction = $deletePromotionAction;
    }

    public function __invoke(DeletePromotionRequest $request): JsonResponse
    {
        $promotionIds = $request->getPromotionIds();

        if (empty($promotionIds)) {
            return response()->json([
                'message' => 'No promotion IDs provided.'
            ], 400);
        }

        $promotions = Promotion::whereIn('id', $promotionIds)->get();

        if ($promotions->isEmpty()) {
            return response()->json([
                'message' => 'No valid promotions found.'
            ], 404);
        }

        $deleted = $this->deletePromotionAction->handle($promotions);

        if ($deleted) {
            $deletedPromotions = Promotion::withTrashed()
                ->with(['relatedModel1', 'relatedModel2'])
                ->whereIn('id', $promotionIds)
                ->get();

            return response()->json([
                'message' => count($promotionIds) > 1
                    ? 'Promotions and related models soft deleted successfully.'
                    : 'Promotion and related models soft deleted successfully.',
                'data' => PromotionResource::collection($deletedPromotions),
            ]);
        }

        return response()->json([
            'message' => 'Failed to delete the promotions.',
        ], 400);
    }
}
