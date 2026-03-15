<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Actions\Admin\v1\AttributeValues\BulkForceDeleteAttributeValuesAction;
use App\Http\Requests\Admin\v1\AttributeValues\BulkIdsRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Jobs\Admin\v1\AttributeValues\BulkForceDeleteAttributeValuesJob;
use Symfony\Component\HttpFoundation\Response;

final readonly class BulkForceDeleteController
{
    private const THRESHOLD = 200;

    public function __construct(
        private BulkForceDeleteAttributeValuesAction $bulkForceDelete,
    ) {}

    public function __invoke(BulkIdsRequest $request)
    {
        $ids = $request->ids();
        $count = count($ids);

        if ($count > self::THRESHOLD) {
            BulkForceDeleteAttributeValuesJob::dispatch($ids);
            return new MessageResponse(
                message: 'Force delete is in process. Your request has been queued.',
                status: Response::HTTP_ACCEPTED,
            );
        }

        $affected = $this->bulkForceDelete->handle($ids);

        return new MessageResponse(
            message: "Force-deleted {$affected} attribute value(s).",
            status: Response::HTTP_OK,
        );
    }
}
