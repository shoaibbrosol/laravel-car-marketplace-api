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

final class StatusUpdateController extends BaseController
{
    public function __invoke(Post $post, Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending','active','non_active','abandoned','rejected'])],
            'reason' => ['nullable','string','max:500'],
        ]);

        $from = (string) $post->status;
        $to = (string) $data['status'];

        if (!$this->isAllowedTransition($from, $to)) {
            return new JsonResponse([
                'message' => 'Invalid status transition',
            ], 422);
        }

        DB::transaction(function () use ($post, $from, $to): void {
            $post->status = $to;
            $post->last_status_changed_at = Carbon::now();
            $post->save();

            activity()
                ->performedOn($post)
                ->causedBy(auth()->user())
                ->useLog('post_status_changed')
                ->withProperties(['method' => 'post_status_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' changed the status of post "' . $post->title . '" status from ' . $from . ' to ' . $to);
            
        });

        return new JsonResponse(['data' => [
            'post_id' => $post->id,
            'from_status' => $from,
            'to_status' => $to,
        ]]);
    }

    private function isAllowedTransition(string $from, string $to): bool
    {
        if ($from === $to) return true;
        return match ($from) {
            'pending' => in_array($to, ['active','rejected'], true),
            'active' => in_array($to, ['non_active','abandoned'], true),
            'non_active' => in_array($to, ['active','abandoned'], true),
            default => in_array($to, ['abandoned'], true),
        };
    }
}
