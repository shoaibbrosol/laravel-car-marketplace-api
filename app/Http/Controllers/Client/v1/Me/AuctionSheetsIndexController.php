<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use App\Models\AuctionSheetDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class AuctionSheetsIndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $search = trim((string) ($request->input('filter.search') ?? $request->input('search') ?? ''));

        $query = AuctionSheetDetail::query()
            ->where('user_id', $user->id)
            ->with(['auctionSheet.medias'])
            ->when($request->status, function ($q) use ($request) {
                $status = $request->status;
                $q->when($status == 'pending', function ($q) {
                    $q->whereIn('status', ['pending', 'opened']);
                })->when($status != 'pending', function ($q) use ($request) {
                    $q->where('status', $request->status);
                });
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('order_number', 'like', '%' . $search . '%')
                       ->orWhere('chassis_number', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('id');

        // Per-status counts for current user's auction sheets
        $counts = [
            'paid' => (int) AuctionSheetDetail::where('user_id', $user->id)
            ->where('status', 'completed')->count(),
            'pending' => (int) AuctionSheetDetail::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'opened'])->count(),
            'cancelled' => (int) AuctionSheetDetail::where('user_id', $user->id)
            ->whereIn('status', ['cancelled', 'rejected'])->count(),
        ];

        $perPage = (int) $request->integer('per_page', (int) config('app.pagination.limit', 10));
        $page = (int) $request->integer('page', 1);
        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => $paginator->getCollection()->values(),
            'counts' => $counts,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
