<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Me;

use App\Models\AuctionSheetDetail;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class StatsController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $activeAdsCount = Post::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        $auctionSheetsPurchasedCount = AuctionSheetDetail::query()
            ->where('user_id', $user->id)
            ->count();

        return response()->json([
            'active_ads' => $activeAdsCount,
            'auction_sheets_purchased_count' => $auctionSheetsPurchasedCount,
            'inspection_count' => 0,
        ]);
    }
}
