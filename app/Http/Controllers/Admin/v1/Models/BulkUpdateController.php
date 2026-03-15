<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Models;

use App\Actions\Admin\v1\Models\BulkUpdateModelsAction;
use App\Http\Payloads\Admin\v1\Models\BulkUpdateModelsPayload;
use App\Http\Requests\Admin\v1\Models\BulkUpdateRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class BulkUpdateController
{
    public function __construct(
        private BulkUpdateModelsAction $bulkUpdate,
    ) {}

    public function __invoke(BulkUpdateRequest $request)
    {
        $raw = $request->payload();
        $modelIds = $raw['model_ids'] ?? [];
        $data = $raw['data'] ?? [];

        if (empty($data)) {
            return new MessageResponse(
                message: 'No updatable fields provided.',
                status: Response::HTTP_BAD_REQUEST,
            );
        }

        $payload = new BulkUpdateModelsPayload($modelIds, $data);
        $affected = $this->bulkUpdate->handle($payload);

        return new MessageResponse(
            message: "Updated {$affected} model(s).",
            status: Response::HTTP_OK,
        );
    }
}
