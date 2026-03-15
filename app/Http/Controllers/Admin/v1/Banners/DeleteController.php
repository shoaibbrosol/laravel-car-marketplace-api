<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banners;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class DeleteController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer','exists:banners,id'],
        ]);

        Banner::whereIn('id', $data['ids'])->delete();

        return response()->json(['deleted' => $data['ids']]);
    }
}
