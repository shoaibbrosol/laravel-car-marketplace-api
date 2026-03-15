<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Actions\Admin\v1\AttributeValues\UpdateAttributeValueAction;
use App\Http\Requests\Admin\v1\AttributeValues\UpdateRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\AttributeValue;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(
        private UpdateAttributeValueAction $updateValue,
    ) {}

    public function __invoke(AttributeValue $attributeValue, UpdateRequest $request)
    {
        $updated = $this->updateValue->handle($attributeValue, $request->payload());

        return new MessageResponse(
            message: __('attribute-value.v1.update.success'),
            status: Response::HTTP_OK,
        );
    }
}
