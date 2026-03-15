<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;
use App\Actions\Admin\v1\ExternalLinks\DeleteExternalLinkAction;
use App\Http\Requests\Admin\v1\ExternalLinks\DeleteRequest;
use App\Http\Resources\Admin\v1\ExternalLinks\ExternalLinkResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final class DeleteController
{
    public function __construct(
        private readonly DeleteExternalLinkAction $deleteExternalLink,
    ) {}

    public function __invoke(DeleteRequest $request, ?ExternalLink $externalLink = null): JsonResponse
    {
        if ($request->has('external_link_id')) {
            $ids = (array) $request->input('external_link_id');

            DB::transaction(function () use ($ids): void {
                $links = ExternalLink::whereIn('id', $ids)->get();
                foreach ($links as $link) {
                    $this->deleteExternalLink->handle($link);
                }
            });

            $deleted = ExternalLink::withTrashed()->whereIn('id', $ids)->get();

            return response()->json([
                'message' => 'External links deleted successfully.',
                'data' => ExternalLinkResource::collection($deleted),
            ], Response::HTTP_OK);
        }

        if (! $externalLink) {
            return response()->json([
                'message' => 'Invalid request.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $deleted = $this->deleteExternalLink->handle($externalLink);

        if (! $deleted) {
            return response()->json([
                'message' => 'Failed to delete external link.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $deletedLink = ExternalLink::withTrashed()->findOrFail($externalLink->id);

        return response()->json([
            'message' => 'External link deleted successfully.',
            'data' => new ExternalLinkResource($deletedLink),
        ], Response::HTTP_OK);
    }
}
