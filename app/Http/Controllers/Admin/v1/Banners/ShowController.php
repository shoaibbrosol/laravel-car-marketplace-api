<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banners;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class ShowController extends BaseController
{
    public function __invoke(Banner $banner): JsonResponse
    {
        return response()->json($banner->load('medias'));
    }
}
