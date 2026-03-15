<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use App\Actions\Admin\v1\Promotions\UpdatePromotionStatusAction;
use App\Http\Requests\Admin\v1\Promotions\PatchActivePromotionRequest;

final class UpdatePromotionStatusController extends Controller
{
    private UpdatePromotionStatusAction $updatePromotionStatusAction;

    public function __construct(UpdatePromotionStatusAction $updatePromotionStatusAction)
    {
        $this->updatePromotionStatusAction = $updatePromotionStatusAction;
    }

    public function __invoke(PatchActivePromotionRequest $request): JsonResponse
    {
        $promotionIds = $request->getPromotionIds();
        if (empty($promotionIds)) {
            return response()->json(['message' => 'No promotion IDs provided.'], 400);
        }

        $promotions = Promotion::whereIn('id', $promotionIds)->get();
        if ($promotions->isEmpty()) {
            return response()->json(['message' => 'No valid promotions found.'], 404);
        }

        $active = $request->getAction();
        $updated = $this->updatePromotionStatusAction->execute($promotions, $active);

        if ($updated) {
            return response()->json([
                'message' => count($promotions) > 1
                    ? 'Promotions status updated successfully.'
                    : 'Promotion status updated successfully.',
                'data' => $promotions->map(fn($p) => [
                    'id' => $p->id,
                    'title' => $p->title,
                    'status' => $p->status,
                ]),
            ]);
        }

        return response()->json(['message' => 'Failed to update promotion status.'], 400);
    }
}
