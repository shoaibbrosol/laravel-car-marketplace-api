<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Faqs;

use App\Actions\Admin\v1\Faqs\UpdateFaqAction;
use App\Http\Requests\Admin\v1\Faqs\UpdateRequest;
use App\Http\Resources\Admin\v1\Faqs\FaqResource;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Faq;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\Response;

final class UpdateController extends BaseController
{
    public function __construct(private readonly UpdateFaqAction $updateFaq)
    {
    }

    public function __invoke(UpdateRequest $request, Faq $faq)
    {
        $updated = $this->updateFaq->handle($faq, $request->payload());

        if (!$updated) {
            return new MessageResponse(
                message: __('faq.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return response()->json([
            'message' => __('faq.v1.update.success'),
            'data' => new FaqResource($faq->refresh()),
        ], Response::HTTP_ACCEPTED);
    }
}
