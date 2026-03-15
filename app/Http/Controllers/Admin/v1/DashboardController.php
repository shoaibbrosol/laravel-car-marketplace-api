<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1;

use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Generator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class DashboardController extends BaseController
{
    public function summary(Request $request): JsonResponse
    {
        [$from, $to] = $this->parseDateRange($request);

        // Listings (Used Cars posts)
        $activatedListings = Post::query()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->where('status', 'active')
            ->count();
        $unactivatedListings = Post::query()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->where('status', '!=', 'active')
            ->count();

        // Users
        $activatedUsers = User::query()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->where('is_active', true)
            ->count();
        $unactivatedUsers = User::query()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->where(function ($q): void {
                $q->where('is_active', false)->orWhereNull('is_active');
            })
            ->count();

        // Simple previous period change (same length immediately preceding)
        $changes = $this->computeChanges($from, $to);
        $listingsPct = (float) ($changes['listings_change_pct'] ?? 0.0);
        $usersPct = (float) ($changes['users_change_pct'] ?? 0.0);

        $listingsPctDisplay = $this->formatPercentage($listingsPct);
        $usersPctDisplay = $this->formatPercentage($usersPct);

        return response()->json([
            'summary' => [
                'listings' => [
                    'activated' => [
                        'amount' => number_format($activatedListings),
                        'percentage' => $listingsPctDisplay,
                        'increment' => $listingsPct >= 0,
                    ],
                    'unactivated' => [
                        'amount' => number_format($unactivatedListings),
                        'percentage' => $listingsPctDisplay,
                        'increment' => $listingsPct >= 0,
                    ],
                ],
                'users' => [
                    'activated' => [
                        'amount' => number_format($activatedUsers),
                        'percentage' => $usersPctDisplay,
                        'increment' => $usersPct >= 0,
                    ],
                    'unactivated' => [
                        'amount' => number_format($unactivatedUsers),
                        'percentage' => $usersPctDisplay,
                        'increment' => $usersPct >= 0,
                    ],
                ],
            ],
            'range' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
            ],
        ]);
    }

    public function timeseries(Request $request): JsonResponse
    {
        [$from, $to] = $this->parseDateRange($request);
        $period = $this->datePeriod($from, $to);
        $labels = [];

        // Preload per-day aggregates for efficiency
        $posts = Post::query()
            ->selectRaw("DATE(created_at) as d, SUM(CASE WHEN status='active' THEN 1 ELSE 0 END) as activated, SUM(CASE WHEN status!='active' THEN 1 ELSE 0 END) as unactivated")
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->groupBy('d')
            ->pluck('activated', 'd')
            ->toArray();
        $postsUn = Post::query()
            ->selectRaw("DATE(created_at) as d, SUM(CASE WHEN status!='active' THEN 1 ELSE 0 END) as unactivated")
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->groupBy('d')
            ->pluck('unactivated', 'd')
            ->toArray();

        $usersAct = User::query()
            ->selectRaw("DATE(created_at) as d, SUM(CASE WHEN COALESCE(is_active, 0)=1 THEN 1 ELSE 0 END) as activated")
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->groupBy('d')
            ->pluck('activated', 'd')
            ->toArray();
        $usersUn = User::query()
            ->selectRaw("DATE(created_at) as d, SUM(CASE WHEN COALESCE(is_active, 0)=0 THEN 1 ELSE 0 END) as unactivated")
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->groupBy('d')
            ->pluck('unactivated', 'd')
            ->toArray();

        $listingActivated = [];
        $listingUnactivated = [];
        $userActivated = [];
        $userUnactivated = [];

        foreach ($period as $day) {
            $d = $day->toDateString();
            $labels[] = $d;
            $listingActivated[] = (int) ($posts[$d] ?? 0);
            $listingUnactivated[] = (int) ($postsUn[$d] ?? 0);
            $userActivated[] = (int) ($usersAct[$d] ?? 0);
            $userUnactivated[] = (int) ($usersUn[$d] ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'listings' => [
                'activated' => $listingActivated,
                'unactivated' => $listingUnactivated,
            ],
            'users' => [
                'activated' => $userActivated,
                'unactivated' => $userUnactivated,
            ],
            'range' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
            ],
        ]);
    }

    private function parseDateRange(Request $request): array
    {
        $to = $request->query('to') ? Carbon::parse((string) $request->query('to'))->startOfDay() : Carbon::now()->startOfDay();
        $days = (int) $request->query('days', 7);
        $from = $request->query('from') ? Carbon::parse((string) $request->query('from'))->startOfDay() : (clone $to)->subDays(max($days - 1, 0));
        return [$from, $to];
    }

    private function datePeriod(Carbon $from, Carbon $to): Generator
    {
        $cursor = (clone $from);
        while ($cursor->lte($to)) {
            yield (clone $cursor);
            $cursor->addDay();
        }
    }

    private function computeChanges(Carbon $from, Carbon $to): array
    {
        $days = $from->diffInDays($to) + 1;
        $prevTo = (clone $from)->subDay();
        $prevFrom = (clone $prevTo)->subDays($days - 1);

        $currListings = Post::whereBetween('created_at', [$from, $to])->count();
        $prevListings = Post::whereBetween('created_at', [$prevFrom, $prevTo])->count();
        $listingsChangePct = $this->pctChange($prevListings, $currListings);

        $currUsers = User::whereBetween('created_at', [$from, $to])->count();
        $prevUsers = User::whereBetween('created_at', [$prevFrom, $prevTo])->count();
        $usersChangePct = $this->pctChange($prevUsers, $currUsers);

        return [
            'listings_change_pct' => $listingsChangePct,
            'users_change_pct' => $usersChangePct,
        ];
    }

    private function pctChange(int $prev, int $curr): ?float
    {
        if ($prev <= 0) {
            return $curr > 0 ? 100.0 : 0.0;
        }
        return round((($curr - $prev) / $prev) * 100, 2);
    }

    private function formatPercentage(float $percentage): string
    {
        $abs = abs($percentage);
        if ($abs > 100) {
            return '100%+';
        }
        return number_format($abs, 0) . '%';
    }
}
