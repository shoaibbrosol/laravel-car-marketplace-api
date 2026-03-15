<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\BannerMedia;

use App\Models\BannerMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class BulkUpdateController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'items' => ['required','array','min:1'],
            'items.*.id' => ['required','integer','exists:banner_media,id'],
            'items.*.grid' => ['sometimes','nullable','string','max:255'],
            'items.*.alt_text' => ['sometimes','nullable','string','max:255'],
            'items.*.sort' => ['sometimes','nullable','integer'],
            'items.*.link' => ['sometimes','nullable','string','max:255'],
            'items.*.app_link' => ['sometimes','nullable','string','max:255'],
            'items.*.slug' => ['sometimes','nullable','string','max:255'],
            'items.*.make_slug' => ['sometimes','nullable','string','max:255'],
            'items.*.model_slug' => ['sometimes','nullable','string','max:255'],
            'items.*.variant_slug' => ['sometimes','nullable','string','max:255'],
            'items.*.path' => ['sometimes','nullable','string','max:255'],
            'items.*.layout' => ['sometimes','nullable','string','max:255'],
            'items.*.is_default' => ['sometimes','boolean'],
        ]);

        $updated = [];
        foreach ($payload['items'] as $item) {
            $media = BannerMedia::find($item['id']);
            $data = $item;
            unset($data['id']);
            if ($media) {
                $media->update($data);
                $updated[] = $media->refresh();
            }
        }

        return response()->json(['updated' => $updated]);
    }
}
