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

final class UpdateController extends BaseController
{
    public function __invoke(Request $request, Banner $banner): JsonResponse
    {
        $data = $request->validate([
            'position' => ['sometimes','integer'],
            'grid' => ['sometimes','nullable','string','max:255'],
            'layout' => ['sometimes','nullable','string','max:255'],
            'view_at' => ['sometimes','nullable','in:mobile,desktop,app,tab'],
            'is_default' => ['sometimes','boolean'],
            // optional medias to append on update
            'medias' => ['sometimes','array'],
            'medias.*.id' => ['sometimes','integer'],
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
            'medias.*.file' => ['sometimes','file','mimes:jpeg,png,jpg,gif,webp,svg','max:5120'],
        ]);
        // Prevent duplicate banner for the same position and view_at (excluding soft-deleted)
        $position = array_key_exists('position', $data) ? (int) $data['position'] : (int) $banner->position;
        $viewAt = array_key_exists('view_at', $data) ? $data['view_at'] : $banner->view_at;
        $duplicateExists = Banner::query()
            ->where('position', $position)
            ->where('view_at', $viewAt)
            ->where('id', '!=', $banner->id)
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

        $banner->update($data);

        // Handle medias: update existing by id or append new
        $mediasInput = $data['medias'] ?? [];
        if ( ! empty($mediasInput)) {
            $mediasFiles = $request->file('medias', []);

            $toCreate = [];
            foreach ($mediasInput as $i => $m) {
                $file = $mediasFiles[$i]['file'] ?? null;

                // Upload file (overrides path if provided)
                if ($file instanceof UploadedFile) {
                    $localPath = 'banners/' . $banner->id;
                    $fileName = Carbon::now()->timestamp . '_banner_' . $banner->id . '_' . $file->getClientOriginalName();
                    $m['path'] = FileService::uploadFile($localPath, $file, $fileName, 's3');
                }

                // Update existing media if id is present and belongs to this banner
                if ( ! empty($m['id'])) {
                    $media = $banner->medias()->where('id', (int) $m['id'])->first();
                    if ($media) {
                        $updatePayload = $m;
                        unset($updatePayload['id'], $updatePayload['file']);
                        $media->update($updatePayload);
                    }
                    continue;
                }

                // Otherwise queue for creation
                unset($m['file']);
                $m['new_banner_id'] = $banner->id;
                $toCreate[] = $m;
            }

            if ( ! empty($toCreate)) {
                $banner->medias()->createMany($toCreate);
            }
        }

        return response()->json($banner->refresh()->load('medias'));
    }
}
