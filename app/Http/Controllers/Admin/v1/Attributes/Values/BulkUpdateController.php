<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Actions\Admin\v1\AttributeValues\BulkUpdateAttributeValuesAction;
use App\Http\Payloads\Admin\v1\AttributeValues\BulkUpdateAttributeValuesPayload;
use App\Http\Requests\Admin\v1\AttributeValues\BulkUpdateRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class BulkUpdateController
{
    public function __construct(
        private BulkUpdateAttributeValuesAction $bulkUpdate,
    ) {}

    public function __invoke(BulkUpdateRequest $request)
    {
        $raw = $request->payload();
        $attributeValuesIds = $raw['attribute_values_ids'] ?? [];
        $data = $raw['data'] ?? [];

        if (empty($data)) {
            return new MessageResponse(
                message: 'No updatable fields provided.',
                status: Response::HTTP_BAD_REQUEST,
            );
        }

        $payload = new BulkUpdateAttributeValuesPayload($attributeValuesIds, $data);
        $affected = $this->bulkUpdate->handle($payload);

        return new MessageResponse(
            message: "Updated {$affected} attribute value(s).",
            status: Response::HTTP_OK,
        );
    }
}
