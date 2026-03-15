<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class AdsCountController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $base = Post::query()->where('user_id', $user->id);

        $counts = [
            'active' => (int) (clone $base)->where('status', 'active')->count(),
            'pending' => (int) (clone $base)->where('status', 'pending')->count(),
            'cancelled' => (int) (clone $base)->where('status', 'cancelled')->count(),
            'non_active' => (int) (clone $base)->where('status', 'non_active')->count(),
            'sold' => (int) (clone $base)->where('status', 'sold')->count(),
        ];

        $counts['total'] = array_sum($counts);

        return response()->json([
            'counts' => $counts,
        ]);
    }
}
