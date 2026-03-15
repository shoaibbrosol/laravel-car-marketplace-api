<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Faqs;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Faqs\FaqResource;

final class ShowController extends BaseController
{
    public function __invoke(Request $request, Faq $faq): JsonResponse
    {
        return new JsonResponse(new FaqResource($faq));
    }
}
