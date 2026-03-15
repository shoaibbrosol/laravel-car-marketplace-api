<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionProducts;

use App\Http\Requests\Admin\v1\SubscriptionProducts\StoreRequest;
use App\Actions\Admin\v1\SubscriptionProducts\CreateSubscriptionProductAction;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class StoreController
{
    public function __construct(
        private CreateSubscriptionProductAction $createProduct,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $product = $this->createProduct->handle(
            payload: $request->payload(),
        );

        activity()
            ->performedOn($product)
            ->causedBy(auth()->user())
            ->useLog('subscription_product_created')
            ->withProperties(['method' => 'subscription_product_created', 'status' => 'success'])
            ->log(auth()->user()->name . ' created subscription product ' . $product->name);

        return response()->json([
            'message' => 'Subscription product created successfully',
            'data' => new SubscriptionProductResource($product->loadMissing(['module'])),
        ], Response::HTTP_CREATED);
    }
}
