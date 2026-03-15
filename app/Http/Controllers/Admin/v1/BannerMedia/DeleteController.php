<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\BannerMedia;

use App\Models\BannerMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class DeleteController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer','exists:banner_media,id'],
        ]);

        BannerMedia::whereIn('id', $data['ids'])->delete();

        return response()->json(['deleted' => $data['ids']]);
    }
}
