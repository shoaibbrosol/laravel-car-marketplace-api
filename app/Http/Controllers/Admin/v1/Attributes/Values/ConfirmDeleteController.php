<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Http\Requests\Admin\v1\AttributeValues\BulkIdsRequest;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class ConfirmDeleteController
{
    private const THRESHOLD = 200;

    public function __invoke(BulkIdsRequest $request): JsonResponse
    {
        $ids = $request->ids();
        $count = count($ids);
        $willQueue = $count > self::THRESHOLD;

        return new JsonResponse([
            'count' => $count,
            'will_queue' => $willQueue,
            'threshold' => self::THRESHOLD,
            'message' => $willQueue
                ? 'Delete is large and will be processed asynchronously.'
                : 'Delete will be performed immediately.',
        ]);
    }
}
