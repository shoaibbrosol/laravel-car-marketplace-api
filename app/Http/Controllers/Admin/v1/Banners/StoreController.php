<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Banners;

use App\Models\Banner;
use App\Services\FileService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller as BaseController;

final class StoreController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'position' => ['required','integer'],
            'grid' => ['nullable','string','max:255'],
            'layout' => ['nullable','string','max:255'],
            'view_at' => ['nullable','in:mobile,desktop,app,tab'],
            'is_default' => ['nullable','boolean'],
            'medias' => ['nullable','array'],
            'medias.*.grid' => ['nullable','string','max:255'],
            'medias.*.alt_text' => ['nullable','string','max:255'],
            'medias.*.sort' => ['nullable','integer'],
            'medias.*.link' => ['nullable','string','max:255'],
            'medias.*.app_link' => ['nullable','string','max:255'],
            'medias.*.slug' => ['nullable','string','max:255'],
            'medias.*.make_slug' => ['nullable','string','max:255'],
            'medias.*.model_slug' => ['nullable','string','max:255'],
            'medias.*.variant_slug' => ['nullable','string','max:255'],
            'medias.*.path' => ['nullable','string','max:255'],
            'medias.*.layout' => ['nullable','string','max:255'],
            'medias.*.is_default' => ['nullable','boolean'],
            // allow file upload in medias via multipart form-data
            'medias.*.file' => ['sometimes','file','mimes:jpeg,png,jpg,gif,webp,svg','max:5120'],
        ]);

        // Prevent duplicate banner for the same position and view_at (excluding soft-deleted)
        $position = (int) ($data['position'] ?? 0);
        $viewAt = $data['view_at'] ?? null;
        $duplicateExists = Banner::query()
            ->where('position', $position)
            ->where('view_at', $viewAt)
            ->whereNull('deleted_at')
            ->exists();
        if ($duplicateExists) {
            return response()->json([
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'A banner already exists for this position and view_at.',
                ],
            ], 422);
        }

        // Extract medias from data to handle file uploads after banner is created (needs banner id)
        $mediasInput = $data['medias'] ?? [];
        unset($data['medias']);

        $banner = Banner::create($data);

        if ( ! empty($mediasInput)) {
            $mediasFiles = $request->file('medias', []);

            $items = [];
            foreach ($mediasInput as $i => $m) {
                // If a file is provided and no explicit path, upload and set path
                $file = $mediasFiles[$i]['file'] ?? null;
                if ($file instanceof UploadedFile && empty($m['path'])) {
                    $localPath = 'banners/' . $banner->id;
                    $fileName = Carbon::now()->timestamp . '_banner_' . $banner->id . '_' . $file->getClientOriginalName();
                    $url = FileService::uploadFile($localPath, $file, $fileName, 's3');
                    $m['path'] = $url;
                }

                unset($m['file']);
                $m['new_banner_id'] = $banner->id;
                $items[] = $m;
            }

            // Create medias for this banner
            $banner->medias()->createMany($items);
        }

        return response()->json($banner->load('medias'), 201);
    }
}
