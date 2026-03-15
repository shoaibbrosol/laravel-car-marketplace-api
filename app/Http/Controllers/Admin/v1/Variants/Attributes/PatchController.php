<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants\Attributes;

use App\Actions\Admin\v1\Variants\Attributes\UpsertVariantAttributesAction;
use App\Http\Requests\Admin\v1\Variants\Attributes\PatchRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Variant;
use Symfony\Component\HttpFoundation\Response;

final readonly class PatchController
{
    public function __construct(
        private UpsertVariantAttributesAction $upsertAction,
    ) {}

    public function __invoke(PatchRequest $request, Variant $variant)
    {
        $this->upsertAction->handle($variant, $request->payload());

        return new MessageResponse(
            message: 'Variant attributes updated successfully.',
            status: Response::HTTP_OK,
        );
    }
}
