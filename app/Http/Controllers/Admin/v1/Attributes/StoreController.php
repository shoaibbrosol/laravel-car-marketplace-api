<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Actions\Admin\v1\Attributes\CreateAttributeAction;
use App\Http\Requests\Admin\v1\Attributes\StoreRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class StoreController
{
    public function __construct(
        private CreateAttributeAction $createAttribute,
    ) {}

    public function __invoke(StoreRequest $request): MessageResponse
    {
        $attribute = $this->createAttribute->handle(
            payload: $request->payload(),
        );
        if (!$attribute) {
            return new MessageResponse(
                message: 'Unable to create attribute. Please try again later.',
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: 'Attribute created successfully.',
            status: Response::HTTP_CREATED,
        );
    }
}
