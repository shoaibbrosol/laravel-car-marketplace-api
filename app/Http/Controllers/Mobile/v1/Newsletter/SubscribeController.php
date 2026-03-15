<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Newsletter;

use App\Actions\Newsletter\SubscribeAction;
use App\Http\Requests\Mobile\v1\Newsletter\SubscribeRequest;
use App\Http\Resources\Client\v1\Newsletter\NewsletterSubscriptionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class SubscribeController extends BaseController
{
    public function __invoke(SubscribeRequest $request, SubscribeAction $action): JsonResponse
    {
        $subscription = $action->handle(
            email: strtolower($request->validated('email')),
            source: 'mobile',
            ip: $request->ip(),
            userAgent: (string) $request->header('User-Agent'),
            userId: optional($request->user())->id
        );

        return (new NewsletterSubscriptionResource($subscription))
            ->response()
            ->setStatusCode(201);
    }
}
