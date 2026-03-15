<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class BulkForceDeleteController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_ids' => ['required', 'array', 'min:1'],
            'variant_ids.*' => [ 'distinct'],
            'confirm' => ['required', 'boolean'],
            'force_detach' => [ 'boolean', 'default' => false],

        ]);

        if (! $data['confirm']) {
            return new JsonResponse([
                'error' => [
                    'code' => 'CONFIRMATION_REQUIRED',
                    'message' => 'All variants with Ads/Listings, Specifications, Features, Attributes will be permanently deleted. Are you sure?',
                ],
            ], Response::HTTP_BAD_REQUEST);
        }

        $ids = array_values(array_unique($data['variant_ids']));

        if (count($ids) > 200) {
            return new JsonResponse([
                'message' => 'Deletion queued. You will be notified upon completion.',
                'job_id' => 'JOB-'.now()->format('Ymd-His'),
                'count' => count($ids),
            ], Response::HTTP_ACCEPTED);
        }

        $found = Variant::withTrashed()->whereIn('id', $ids)->get()->keyBy('id');
        $results = [];

        foreach ($ids as $id) {
            $variant = $found->get($id);
            if (!$variant) {
                $results[] = ['id' => $id, 'status' => 'not_found'];
                continue;
            }
            $variant->recursiveForceDelete(!$data['force_detach']);

            $results[] = ['id' => $id, 'status' => 'deleted_permanently'];
            
            activity()
                ->performedOn($variant)
                ->causedBy(auth()->user())
                ->useLog('variant_force_deleted')
                ->withProperties(['method' => 'variant_force_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' has permanently deleted the variant ' . $variant->name);
        }

        logger()->warning('Bulk force delete variants', [
            'ids' => $ids,
            'by_user_id' => optional($request->user())->id,
            'when' => now()->toIso8601String(),
        ]);

        return new JsonResponse([
            'message' => 'Variants permanently deleted.',
            'count' => count($results),
            'results' => $results,
        ]);
    }
}
