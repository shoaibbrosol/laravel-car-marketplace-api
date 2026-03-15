<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\JsonResponse;

final class KpiController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $dateFrom = $request->date_from ? Carbon::parse((string) $request->date_from)->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $dateTo   = $request->date_to ? Carbon::parse((string) $request->date_to)->endOfDay() : Carbon::now()->endOfDay();

        $base = Post::query()->whereBetween('created_at', [$dateFrom, $dateTo]);

        $total = (clone $base)->count();
        $active = (clone $base)->where('status', 'active')->count();
        $pending = (clone $base)->where('status', 'pending')->count();
        $abandoned = (clone $base)->where('status', 'abandoned')->count();

        return new JsonResponse([
            'data' => [
                'total_ads' => $total,
                'total_active_ads' => $active,
                'pending_ads' => $pending,
                'abandoned_ads' => $abandoned,
            ],
            'meta' => [
                'date_from' => $dateFrom->toIso8601String(),
                'date_to' => $dateTo->toIso8601String(),
            ],
        ]);
    }
}
