<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banners;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class RestoreController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer'],
        ]);

        $restored = [];
        $banners = Banner::withTrashed()->whereIn('id', $data['ids'])->get();
        foreach ($banners as $banner) {
            if ($banner->trashed()) {
                $banner->restore();
            }
            $restored[] = $banner->fresh();
        }

        return response()->json(['restored' => $restored]);
    }
}
