<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banners;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class IndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = Banner::query()->with('medias');

        if ($request->filled('position')) {
            $query->where('position', (int) $request->input('position'));
        }
        if ($request->filled('layout')) {
            $query->where('layout', $request->input('layout'));
        }
        if ($request->filled('grid')) {
            $query->where('grid', $request->input('grid'));
        }

        $perPage = (int) ($request->integer('per_page') ?: 15);
        $data = $query->orderByDesc('id')->paginate($perPage);

        return response()->json($data);
    }
}
