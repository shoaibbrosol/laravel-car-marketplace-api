<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\Rule;

final class AdsBulkToggleController extends BaseController
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer'],
            'status' => ['required','string', Rule::in(['active','non_active','sold'])],
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        if (empty($ids)) {
            return response()->json([
                'error' => [
                    'code' => 'EMPTY_IDS',
                    'message' => 'No valid post IDs provided.',
                ],
            ], 422);
        }

        // Only allow toggling for ads that are already in active/non_active/sold states and owned by the user
        $eligibleIds = Post::query()
            ->where('user_id', $user->id)
            ->whereIn('id', $ids)
            ->whereIn('status', ['active','non_active','sold'])
            ->pluck('id')
            ->map(fn($v) => (int) $v)
            ->all();

        if (empty($eligibleIds)) {
            return response()->json([
                'data' => [
                    'requested_ids' => $ids,
                    'updated_ids' => [],
                    'not_found_or_not_allowed' => $ids,
                    'status' => $validated['status'],
                    'updated_count' => 0,
                ],
            ]);
        }

        $updatedCount = Post::query()
            ->whereIn('id', $eligibleIds)
            ->update([
                'status' => $validated['status'],
                'last_status_changed_at' => now(),
            ]);

        $notAllowed = array_values(array_diff($ids, $eligibleIds));

        return response()->json([
            'data' => [
                'requested_ids' => $ids,
                'updated_ids' => $eligibleIds,
                'not_found_or_not_allowed' => $notAllowed,
                'status' => $validated['status'],
                'updated_count' => (int) $updatedCount,
            ],
        ]);
    }
}
