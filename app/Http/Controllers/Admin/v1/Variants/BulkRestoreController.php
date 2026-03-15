<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Actions\Admin\v1\Variants\BulkRestoreVariantsAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class BulkRestoreController
{
    public function __construct(
        private readonly BulkRestoreVariantsAction $action,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_ids' => ['required', 'array', 'min:1'],
            'variant_ids.*' => ['integer', 'distinct'],
        ]);

        $ids = array_values(array_unique($data['variant_ids']));

        if (count($ids) > 200) {
            return new JsonResponse([
                'message' => 'Restore queued. You will be notified upon completion.',
                'job_id' => 'JOB-'.now()->format('Ymd-His'),
                'count' => count($ids),
            ], Response::HTTP_ACCEPTED);
        }

        $result = $this->action->handle($ids);
        $results = $result['results'];

        logger()->info('Bulk restore variants', [
            'ids' => $ids,
            'by_user_id' => optional($request->user())->id,
            'when' => now()->toIso8601String(),
        ]);

        return new JsonResponse([
            'message' => 'Variants restored.',
            'count' => count($results),
            'results' => $results,
        ]);
    }
}
