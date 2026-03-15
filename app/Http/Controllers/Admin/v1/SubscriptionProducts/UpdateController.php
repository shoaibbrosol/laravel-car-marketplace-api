<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\SubscriptionProducts;

use App\Models\SubscriptionProduct;
use App\Http\Requests\Admin\v1\SubscriptionProducts\UpdateRequest;
use App\Actions\Admin\v1\SubscriptionProducts\UpdateSubscriptionProductAction;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductResource;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(
        private UpdateSubscriptionProductAction $updateProduct,
    ) {}

    public function __invoke(UpdateRequest $request, SubscriptionProduct $subscriptionProduct)
    {
        $product = $this->updateProduct->handle(
            product: $subscriptionProduct,
            payload: $request->payload(),
        );

        activity()
            ->performedOn($product)
            ->causedBy(auth()->user())
            ->useLog('subscription_product_updated')
            ->withProperties(['method' => 'subscription_product_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' updated subscription product ' . $product->name);

        return response()->json([
            'message' => 'Subscription product updated successfully',
            'data' => new SubscriptionProductResource($product->loadMissing(['module'])),
        ], Response::HTTP_OK);
    }
}
