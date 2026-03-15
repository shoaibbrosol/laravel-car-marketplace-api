<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Actions\Admin\v1\Attributes\DeleteAttributeAction;
use App\Http\Requests\Admin\v1\Attributes\DeleteRequest;
use App\Http\Resources\Admin\v1\Attributes\AttributeResource;
use App\Models\Attribute;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Jobs\Admin\v1\Attributes\BulkDeleteAttributesJob;
use App\Mail\Admin\v1\Attributes\AttributesDeleted;
use Symfony\Component\HttpFoundation\Response;

final class DeleteController
{
    public function __construct(
        private readonly DeleteAttributeAction $deleteAttribute,
    ) {}

    /**
     * Handle attribute deletion (single or multiple)
     */
    public function __invoke(DeleteRequest $request, ?Attribute $attribute = null): JsonResponse
    {
        // Bulk deletion if attribute_ids or attribute_id provided
        $attributeIds = $request->input('attribute_ids', $request->input('attribute_id'));
        if (is_array($attributeIds)) {
            // Normalize
            $attributeIds = array_values($attributeIds);
            if (count($attributeIds) === 0) {
                return response()->json([
                    'message' => 'Please provide at least one attribute id to delete.',
                ], Response::HTTP_BAD_REQUEST);
            }

            // If more than 200 attributes to delete, dispatch a queued job
            if (count($attributeIds) > 200) {
                $user = Auth::user();
                BulkDeleteAttributesJob::dispatch($attributeIds, $user?->id)->onQueue('default');

                return response()->json([
                    'message' => 'Bulk delete has been queued. You will receive an email once it is completed.',
                    'queued' => true,
                    'count' => count($attributeIds),
                ], Response::HTTP_ACCEPTED);
            }

            DB::transaction(function () use ($attributeIds) {
                $attributes = Attribute::whereIn('id', $attributeIds)->get();
                foreach ($attributes as $attr) {
                    $this->deleteAttribute->handle($attr);
                    activity()
                        ->performedOn($attr)
                        ->causedBy(auth()->user())
                        ->useLog('attribute_deleted')
                        ->withProperties(['method' => 'attribute_deleted', 'status' => 'success'])
                        ->log(auth()->user()->name . ' deleted attribute ' . $attr->name);
                }
            });

            // Send email and audit log for synchronous bulk delete
            $user = Auth::user();
            $roleNames = $user?->getRoleNames()->implode(', ') ?? 'N/A';
            $timestamp = now()->toDateTimeString();

            if ($user && $user->email) {
                Mail::to($user->email)->queue(new AttributesDeleted($attributeIds, $timestamp, $user, $roleNames));
            }

            // Fetch soft-deleted records with relations for response
            $deletedAttributes = Attribute::withTrashed()
                ->with(['subCategories', 'attributeValues'])
                ->whereIn('id', $attributeIds)
                ->get();

            return response()->json([
                'message' => 'Attributes soft deleted successfully.',
                'data' => AttributeResource::collection($deletedAttributes),
            ], Response::HTTP_OK);
        }

        // Single deletion path using route model binding
        if (!$attribute) {
            return response()->json([
                'message' => 'No attribute specified to delete.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $deleted = $this->deleteAttribute->handle($attribute);
        if (!$deleted) {
            return response()->json([
                'message' => 'Failed to delete the attribute.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Audit log and email for single deletion
        $user = Auth::user();
        $roleNames = $user?->getRoleNames()->implode(', ') ?? 'N/A';
        $timestamp = now()->toDateTimeString();
        logger()->info(sprintf(
            '%s having %s deleted attributes (IDs: %s) at %s',
            $user?->name ?? 'System',
            $roleNames,
            (string) $attribute->id,
            $timestamp
        ));

        if ($user && $user->email) {
            Mail::to($user->email)->send(new AttributesDeleted([(int) $attribute->id], $timestamp, $user, $roleNames));
        }

        $deletedAttribute = Attribute::withTrashed()
            ->with(['subCategories', 'attributeValues'])
            ->findOrFail($attribute->id);

        return response()->json([
            'message' => 'Attribute soft deleted successfully.',
            'data' => new AttributeResource($deletedAttribute),
        ], Response::HTTP_OK);
    }
}
