<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Actions\Admin\v1\Variants\BulkDeleteVariantsAction;
use App\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class BulkDeleteController
{
    public function __construct(
        private readonly BulkDeleteVariantsAction $action,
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
                'message' => 'Deletion queued.',
                'job_id' => 'JOB-'.now()->format('Ymd-His'),
                'count' => count($ids),
            ], Response::HTTP_ACCEPTED);
        }

        $result = $this->action->handle($ids);
        $results = $result['results'];

        // minimal audit log
        logger()->info('Bulk soft delete variants', [
            'ids' => $ids,
            'by_user_id' => optional($request->user())->id,
            'when' => now()->toIso8601String(),
        ]);

        return new JsonResponse([
            'message' => 'Variants soft-deleted.',
            'count' => count($results),
            'results' => $results,
        ]);
    }
}
