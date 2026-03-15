<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use App\Actions\Admin\v1\Promotions\CreatePromotionAction;
use App\Http\Requests\Admin\v1\Promotion\StorePromotionRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Admin\v1\Promotions\PromotionResource;

final readonly class StorePromotionController
{
    private CreatePromotionAction $createPromotionAction;

    public function __construct(CreatePromotionAction $createPromotionAction)
    {
        $this->createPromotionAction = $createPromotionAction;
    }

    public function __invoke(StorePromotionRequest $request)
    {
        try {
            $payload = $request->payload();
            $promotion = $this->createPromotionAction->handle($payload->toArray());

            return response()->json([
                'message' => __('promotion.v1.create.success'),
                'data' => new PromotionResource($promotion),
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            return new MessageResponse(
                message: 'Failed to create promotion: ' . $e->getMessage(),
                status: Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
