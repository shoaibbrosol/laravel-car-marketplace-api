<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Actions\Admin\v1\AttributeValues\BulkRestoreAttributeValuesAction;
use App\Http\Requests\Admin\v1\AttributeValues\BulkIdsRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Jobs\Admin\v1\AttributeValues\BulkRestoreAttributeValuesJob;
use App\Models\AttributeValue;
use Symfony\Component\HttpFoundation\Response;

final readonly class BulkRestoreController
{
    private const THRESHOLD = 200;

    public function __construct(
        private BulkRestoreAttributeValuesAction $restoreAction,
    ) {}

    public function __invoke(BulkIdsRequest $request)
    {
        $ids = $request->ids();
        $count = count($ids);

        if ($count > self::THRESHOLD) {
            BulkRestoreAttributeValuesJob::dispatch($ids);
            return new MessageResponse(
                message: 'Restore is in process. Your request has been queued.',
                status: Response::HTTP_ACCEPTED,
            );
        }

        $affected = $this->restoreAction->handle($ids);

        return new MessageResponse(
            message: "Restored {$affected} attribute value(s).",
            status: Response::HTTP_OK,
        );
    }
}
