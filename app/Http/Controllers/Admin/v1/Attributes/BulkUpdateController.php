<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Http\Requests\Admin\v1\Attributes\BulkUpdateRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Actions\Admin\v1\Attributes\BulkUpdateAttributesAction;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class BulkUpdateController
{
    public function __construct(private readonly BulkUpdateAttributesAction $action) {}

    public function __invoke(BulkUpdateRequest $request): Response|Responsable
    {
        $payload = $request->payload();
        $ids = $payload['ids'];
        $fields = $payload['fields'];

        $result = $this->action->handle($ids, $fields);

        if (!empty($result['missing'])) {
            return new JsonResponse([
                'message' => 'Some attributes were not found.',
                'missing' => $result['missing'],
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (!empty($result['errors'])) {
            return new JsonResponse([
                'message' => 'Attributes updated with some errors.',
                'errors' => $result['errors'],
                'updated_count' => $result['updated_count'] ?? 0,
            ], Response::HTTP_ACCEPTED);
        }

        return new JsonResponse([
            'message' => 'Attributes updated successfully.',
            'updated_count' => $result['updated_count'] ?? 0,
        ], Response::HTTP_ACCEPTED);
    }
}
