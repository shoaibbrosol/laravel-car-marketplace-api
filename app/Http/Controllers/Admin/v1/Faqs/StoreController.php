<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Faqs;

use App\Actions\Admin\v1\Faqs\CreateFaqAction;
use App\Http\Requests\Admin\v1\Faqs\StoreRequest;
use App\Http\Resources\Admin\v1\Faqs\FaqResource;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\Response;

final class StoreController extends BaseController
{
    public function __construct(private readonly CreateFaqAction $createFaq)
    {
    }

    public function __invoke(StoreRequest $request)
    {
        $faq = $this->createFaq->handle(
            payload: $request->payload(),
        );

        if (!$faq) {
            return new MessageResponse(
                message: __('faq.v1.create.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return response()->json([
            'message' => __('faq.v1.create.success'),
            'data' => new FaqResource($faq),
        ], Response::HTTP_CREATED);
    }
}
