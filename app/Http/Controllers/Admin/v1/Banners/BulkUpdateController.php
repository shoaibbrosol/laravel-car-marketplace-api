<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banners;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class BulkUpdateController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'items' => ['required','array','min:1'],
            'items.*.id' => ['required','integer','exists:banners,id'],
            'items.*.position' => ['sometimes','integer'],
            'items.*.grid' => ['sometimes','nullable','string','max:255'],
            'items.*.promotion_id' => ['sometimes','nullable','integer'],
            'items.*.layout' => ['sometimes','nullable','string','max:255'],
            'items.*.view_at' => ['sometimes','nullable','in:mobile,desktop,app,tab'],
            'items.*.is_default' => ['sometimes','boolean'],
        ]);

        $updated = [];
        foreach ($payload['items'] as $item) {
            $banner = Banner::find($item['id']);
            $data = $item;
            unset($data['id']);
            if ($banner) {
                $banner->update($data);
                $updated[] = $banner->refresh();
            }
        }

        return response()->json(['updated' => $updated]);
    }
}
