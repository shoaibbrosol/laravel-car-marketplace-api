<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Actions\Admin\v1\Promotions\UpdatePromotionAction;
use App\Http\Requests\Admin\v1\Promotions\UpdatePromotionRequest;
use App\Models\Promotion;

final readonly class UpdatePromotionController
{
    public function __construct(
        private UpdatePromotionAction $updatePromotionAction,
    ) {}

    public function __invoke(UpdatePromotionRequest $request, Promotion $promotion)
    {
        $updated = $this->updatePromotionAction->handle(
            promotion: $promotion,
            payload: $request->payload()->toArray(),
        );

        if (! $updated) {
            return new MessageResponse(
                message: __('promotion.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return response()->json([
            'message' => __('promotion.v1.update.success'),
            'data' => $promotion,
        ]);
    }
}
