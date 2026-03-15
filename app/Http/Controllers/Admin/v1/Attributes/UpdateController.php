<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Actions\Admin\v1\Attributes\UpdateAttributeAction;
use App\Http\Requests\Admin\v1\Attributes\UpdateRequest;
use App\Http\Resources\Admin\v1\Attributes\AttributeResource;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Attribute;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateController
{
    public function __construct(private UpdateAttributeAction $updateAttribute) {}

    public function __invoke(UpdateRequest $request, Attribute $attribute)
    {
        $this->updateAttribute->handle($attribute, $request->payload());
        return new MessageResponse(__('attribute.v1.update.success'), Response::HTTP_OK);
    }
}
