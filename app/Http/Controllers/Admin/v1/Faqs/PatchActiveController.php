<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Faqs;

use App\Actions\Admin\v1\Faqs\UpdateFaqActiveAction;
use App\Http\Requests\Admin\v1\Faqs\PatchActiveRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Faq;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\Response;

final class PatchActiveController extends BaseController
{
    public function __construct(private readonly UpdateFaqActiveAction $updateActive)
    {
    }

    public function __invoke(PatchActiveRequest $request)
    {
        $validated = $request->validated();
        $faqIds = $validated['faq_ids'];
        $action = $validated['action'];

        foreach ($faqIds as $id) {
            $faq = Faq::findOrFail($id);
            $active = $action === 'active';
            if (!$this->updateActive->execute($faq, $active)) {
                return new MessageResponse(
                    message: __('faq.v1.update.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }
        }

        return new MessageResponse(
            message: __('faq.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}
