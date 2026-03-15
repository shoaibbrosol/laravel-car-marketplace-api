<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\BannerMedia;

use App\Models\BannerMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class ForceDeleteController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer'],
        ]);

        $medias = BannerMedia::withTrashed()->whereIn('id', $data['ids'])->get();
        foreach ($medias as $media) {
            $media->forceDelete();
        }

        return response()->json(['force_deleted' => $data['ids']]);
    }
}
