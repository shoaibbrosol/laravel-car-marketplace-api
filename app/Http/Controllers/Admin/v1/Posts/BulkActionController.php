<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

final class BulkActionController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['approve','reject','activate','deactivate','abandon','sold','delete'])],
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer','exists:posts,id'],
            'reason' => ['nullable','string','max:500'],
        ]);

        $map = [
            'approve' => 'active',
            'reject' => 'rejected',
            'activate' => 'active',
            'deactivate' => 'non_active',
            'abandon' => 'abandoned',
            'sold' => 'sold',
            'delete' => 'deleted',
        ];

        $targetStatus = $map[$data['action']];
        $results = [];

        $posts = Post::query()->whereIn('id', $data['ids'])->get();
        foreach ($posts as $post) {
            $from = (string) ($post->status ?? 'pending');

            if ($data['action'] === 'delete') {
                // Soft delete only
                if ($post->trashed()) {
                    $results[] = [
                        'id' => $post->id,
                        'status' => 'skipped',
                        'message' => 'Already deleted',
                    ];
                    continue;
                }
                $post->delete();

                activity()
                    ->performedOn($post)
                    ->causedBy(auth()->user())
                    ->useLog('post_deleted')
                    ->withProperties(['method' => 'post_bulk_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has deleted the post titled: ' . $post->title);

                $results[] = [
                    'id' => $post->id,
                    'status' => 'success',
                    'action' => 'delete',
                ];
                continue;
            }

            if (!$this->isAllowedTransition($from, $targetStatus)) {
                $results[] = [
                    'id' => $post->id,
                    'status' => 'failed',
                    'message' => 'Invalid transition',
                    'from' => $from,
                    'to' => $targetStatus,
                ];
                continue;
            }

            try {
                DB::transaction(function () use ($post, $from, $targetStatus): void {
                    $post->status = $targetStatus;
                    $post->last_status_changed_at = Carbon::now();
                    $post->save();
                });

                $results[] = [
                    'id' => $post->id,
                    'status' => 'success',
                    'from' => $from,
                    'to' => $targetStatus,
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'id' => $post->id,
                    'status' => 'failed',
                    'message' => $e->getMessage(),
                ];
            }
        }

        $summary = [
            'success' => collect($results)->where('status','success')->count(),
            'failed' => collect($results)->where('status','failed')->count(),
            'skipped' => collect($results)->where('status','skipped')->count(),
            'total' => count($results),
        ];

        return new JsonResponse([
            'data' => $results,
            'meta' => [
                'summary' => $summary,
            ],
        ]);
    }

    private function isAllowedTransition(string $from, string $to): bool
    {
        if ($from === $to) return true;
        return match ($from) {
            'pending' => in_array($to, ['active','rejected'], true),
            'active' => in_array($to, ['non_active','abandoned','sold'], true),
            'non_active' => in_array($to, ['active','abandoned','sold'], true),
            default => in_array($to, ['abandoned'], true),
        };
    }
}
