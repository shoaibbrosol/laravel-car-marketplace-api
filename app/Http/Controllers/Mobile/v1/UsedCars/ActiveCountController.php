<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\UsedCars;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class ActiveCountController extends BaseController
{
    public function __invoke(): JsonResponse
    {
        $count = Post::query()
            ->where('status', 'active')
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereNull('post_expiry_date')
                    ->orWhere('post_expiry_date', '>=', now());
            })
            ->count();

        return response()->json([
            'count' => $count,
        ]);
    }
}
