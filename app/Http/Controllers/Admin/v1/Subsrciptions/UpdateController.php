<?php

namespace App\Http\Controllers\Admin\v1\Subsrciptions;

use App\Actions\Admin\v1\Subscriptions\UpdateSubscriptionAction;
use App\Http\Requests\Admin\v1\Subscriptions\StoreRequest;
use App\Http\Resources\Admin\v1\Subscriptions\SubscriptionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final readonly class UpdateController 
{
    public function __construct(
        private UpdateSubscriptionAction $updateAction,
    ) {}

    public function __invoke(StoreRequest $request)
    {
         $product = $this->updateAction->handle(
            payload: $request->payload(),
        );

        activity()
            ->performedOn($product)
            ->causedBy(auth()->user())
            ->useLog('subscription_updated')
            ->withProperties(['method' => 'subscription_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' updated subscription');

        return response()->json([
            'message' => 'Subscription product updated successfully',
            'data' => new SubscriptionResource($product),
        ], Response::HTTP_OK);
    }
}
