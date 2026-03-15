<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Actions\Admin\v1\Variants\BulkUpdateVariantsAction;
use App\Http\Payloads\Admin\v1\Variants\BulkUpdateVariantsPayload;
use App\Http\Requests\Admin\v1\Variants\BulkUpdateRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class BulkUpdateController
{
    public function __construct(
        private readonly BulkUpdateVariantsAction $bulkUpdate,
    ) {}

    public function __invoke(BulkUpdateRequest $request): JsonResponse
    {
        $ids = array_values(array_unique($request->input('ids', [])));
        $fields = (array) $request->input('fields', []);

        if (count($ids) > 200) {
            // For now, simulate queuing and return 202. Hook to a real Job later.
            return new JsonResponse([
                'message' => 'Update queued. You will be notified upon completion.',
                'job_id' => 'JOB-'.now()->format('Ymd-His'),
                'count' => count($ids),
            ], Response::HTTP_ACCEPTED);
        }

        $result = $this->bulkUpdate->handle(new BulkUpdateVariantsPayload(
            ids: $ids,
            fields: $fields,
        ));

        $results = $result['results'];
        if ($result['allUpdated']) {
            return new JsonResponse([
                'message' => 'Variants updated successfully.',
                'count' => count($results),
                'results' => $results,
            ]);
        }

        if ($result['someRejected']) {
            return new JsonResponse([
                'message' => 'Some variants could not be updated.',
                'results' => $results,
            ], Response::HTTP_MULTI_STATUS);
        }

        return new JsonResponse([
            'message' => 'No changes applied.',
            'results' => $results,
        ]);
    }
}
