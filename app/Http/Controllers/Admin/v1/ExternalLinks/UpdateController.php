<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;
use App\Actions\Admin\v1\ExternalLinks\UpdateExternalLinkAction;
use App\Http\Requests\Admin\v1\ExternalLinks\UpdateRequest;
use App\Http\Resources\Admin\v1\ExternalLinks\ExternalLinkResource;
use App\Services\FileService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class UpdateController
{
    public function __construct(
        private readonly UpdateExternalLinkAction $updateExternalLink,
    ) {}

    public function __invoke(UpdateRequest $request, ExternalLink $externalLink): JsonResponse
    {
        $payload = $request->payload();

        // If a media file is provided in form-data, upload and set media_url
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $original = $file->getClientOriginalName();
            $filename = time() . '_external_link_' . $original;
            $path = 'external_links';
            $url = FileService::uploadFile($path, $file, $filename, 's3');
            $payload['media_url'] = $url;
        }

        $updated = $this->updateExternalLink->handle(
            externalLink: $externalLink,
            payload: $payload,
        );

        if (! $updated) {
            return response()->json([
                'message' => 'Failed to update external link.',
                'data' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'message' => 'External link updated successfully.',
            'data' => new ExternalLinkResource($externalLink),
        ], Response::HTTP_OK);
    }
}
