<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\BannerMedia;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class IndexController extends BaseController
{
    public function __invoke(Banner $banner): JsonResponse
    {
        $medias = $banner->medias()->orderBy('sort')->get();
        return response()->json($medias);
    }
}
