<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use Symfony\Component\HttpFoundation\Response;
use App\Actions\Admin\v1\AttributeValues\CreateAttributeValueAction;
use App\Http\Requests\Admin\v1\AttributeValues\StoreRequest;
use App\Http\Resources\Admin\v1\AttributeValues\AttributeValueResource;
use App\Http\Responses\Admin\v1\MessageResponse;

final readonly class StoreController
{
    public function __construct(
        private CreateAttributeValueAction $createValue,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        $value = $this->createValue->handle(
            payload: $request->payload(),
        );

        return new MessageResponse(
            message: __('attribute-value.v1.store.success'),
            status: Response::HTTP_OK,
        );

    }
}
