<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\BannerMedia;

use App\Models\BannerMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Services\FileService;
use Carbon\Carbon;

final class StoreController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'new_banner_id' => ['required','integer','exists:banners,id'],
            'items' => ['nullable','array'],
            'items.*.grid' => ['nullable','string','max:255'],
            'items.*.alt_text' => ['nullable','string','max:255'],
            'items.*.sort' => ['nullable','integer'],
            'items.*.link' => ['nullable','string','max:255'],
            'items.*.app_link' => ['nullable','string','max:255'],
            'items.*.slug' => ['nullable','string','max:255'],
            'items.*.make_slug' => ['nullable','string','max:255'],
            'items.*.model_slug' => ['nullable','string','max:255'],
            'items.*.variant_slug' => ['nullable','string','max:255'],
            'items.*.path' => ['nullable','string','max:255'],
            'items.*.layout' => ['nullable','string','max:255'],
            'items.*.is_default' => ['nullable','boolean'],
            // allow uploading files within items via multipart form-data
            'items.*.file' => ['sometimes','file','mimes:jpeg,png,jpg,gif,webp,svg','max:5120'],
            'grid' => ['sometimes','nullable','string','max:255'],
            'alt_text' => ['sometimes','nullable','string','max:255'],
            'sort' => ['sometimes','nullable','integer'],
            'link' => ['sometimes','nullable','string','max:255'],
            'app_link' => ['sometimes','nullable','string','max:255'],
            'slug' => ['sometimes','nullable','string','max:255'],
            'make_slug' => ['sometimes','nullable','string','max:255'],
            'model_slug' => ['sometimes','nullable','string','max:255'],
            'variant_slug' => ['sometimes','nullable','string','max:255'],
            'path' => ['sometimes','nullable','string','max:255'],
            'layout' => ['sometimes','nullable','string','max:255'],
            'is_default' => ['sometimes','boolean'],
            // allow single file upload (non-items)
            'file' => ['sometimes','file','mimes:jpeg,png,jpg,gif,webp,svg','max:5120'],
        ]);

        if (!empty($data['items'])) {
            $itemsInput = $request->input('items', []);
            $itemsFiles = $request->file('items', []);

            $items = [];
            foreach ($itemsInput as $i => $m) {
                $m['new_banner_id'] = $data['new_banner_id'];

                // If file is provided for this item and path not given, upload and set path
                $file = $itemsFiles[$i]['file'] ?? null;
                if ($file instanceof \Illuminate\Http\UploadedFile && empty($m['path'])) {
                    $localPath = 'banners/' . $data['new_banner_id'];
                    $fileName = Carbon::now()->timestamp . '_banner_' . $data['new_banner_id'] . '_' . $file->getClientOriginalName();
                    $url = FileService::uploadFile($localPath, $file, $fileName, 's3');
                    $m['path'] = $url;
                }

                unset($m['file']);
                $items[] = $m;
            }

            $created = BannerMedia::insert($items);
            return response()->json(['success' => (bool) $created]);
        }

        // Single create (non-items) - support direct file upload
        if ($request->hasFile('file') && empty($data['path'])) {
            $file = $request->file('file');
            $localPath = 'banners/' . $data['new_banner_id'];
            $fileName = Carbon::now()->timestamp . '_banner_' . $data['new_banner_id'] . '_' . $file->getClientOriginalName();
            $data['path'] = FileService::uploadFile($localPath, $file, $fileName, 's3');
        }

        $media = BannerMedia::create($data);
        return response()->json($media, 201);
    }
}
