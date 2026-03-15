<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\ExternalLinks;

use App\Actions\Admin\v1\ExternalLinks\CreateExternalLinkAction;
use App\Http\Requests\Admin\v1\ExternalLinks\StoreRequest;
use App\Http\Resources\Admin\v1\ExternalLinks\ExternalLinkResource;
use App\Services\FileService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class StoreController
{
    public function __construct(
        private readonly CreateExternalLinkAction $createExternalLink,
    ) {}

    public function __invoke(StoreRequest $request): JsonResponse
    {
        $payload = $request->payload();

        // If a media file is provided in form-data, upload to storage and set media_url
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $original = $file->getClientOriginalName();
            $filename = time() . '_external_link_' . $original;
            $path = 'external_links';
            $url = FileService::uploadFile($path, $file, $filename, 's3');
            $payload['media_url'] = $url;
        }

        $externalLink = $this->createExternalLink->handle(
            payload: $payload,
        );

        if ( ! $externalLink) {
            return response()->json([
                'message' => 'Failed to create external link.',
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'message' => 'External link created successfully.',
            'data' => new ExternalLinkResource($externalLink),
        ], Response::HTTP_CREATED);
    }
}
