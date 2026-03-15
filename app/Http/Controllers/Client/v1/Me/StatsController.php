<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Me;

use App\Models\AuctionSheetDetail;
use App\Models\Post;
use App\Models\WishList;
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

        $wishLists = WishList::where('user_id', $user->id)
        ->with('post')
        ->whereHas('post')
        ->count();

        return response()->json([
            'myAds' => $activeAdsCount,
            'myAuctionSheets' => $auctionSheetsPurchasedCount,
            'myWishLists' => $wishLists,
            'myInspections' => 0
        ]);
    }
}
