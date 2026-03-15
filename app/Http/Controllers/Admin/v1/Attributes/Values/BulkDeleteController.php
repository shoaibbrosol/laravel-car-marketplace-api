<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Actions\Admin\v1\AttributeValues\BulkSoftDeleteAttributeValuesAction;
use App\Http\Requests\Admin\v1\AttributeValues\BulkIdsRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Jobs\Admin\v1\AttributeValues\BulkSoftDeleteAttributeValuesJob;
use App\Models\AttributeValue;
use Symfony\Component\HttpFoundation\Response;

final readonly class BulkDeleteController
{
    private const THRESHOLD = 200;

    public function __construct(
        private BulkSoftDeleteAttributeValuesAction $deleteAction,
    ) {}

    public function __invoke(BulkIdsRequest $request)
    {
        $ids = $request->ids();
        $count = count($ids);

        if ($count > self::THRESHOLD) {
            BulkSoftDeleteAttributeValuesJob::dispatch($ids);
            return new MessageResponse(
                message: 'Delete is in process. Your request has been queued.',
                status: Response::HTTP_ACCEPTED,
            );
        }

        $affected = $this->deleteAction->handle($ids);

        return new MessageResponse(
            message: "Soft-deleted {$affected} attribute value(s).",
            status: Response::HTTP_OK,
        );
    }
}
