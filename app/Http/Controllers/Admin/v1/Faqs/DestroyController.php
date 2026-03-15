<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Faqs;

use App\Actions\Admin\v1\Faqs\DeleteFaqAction;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Faq;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\Response;

final class DestroyController extends BaseController
{
    public function __construct(private readonly DeleteFaqAction $deleteFaq)
    {
    }

    public function __invoke(Faq $faq)
    {
        $deleted = $this->deleteFaq->handle($faq);

        if (!$deleted) {
            return new MessageResponse(
                message: __('faq.v1.delete.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('faq.v1.delete.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
