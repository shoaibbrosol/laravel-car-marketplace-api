<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Laravel\Facades\Image;

final class MediaService
{
    /**
     *
     * Create Media
     *
     */
    public static function createMedia(
        $model,
        $type,
        $files,
        $modelClass,
        $thumbnail = false,
        $media_ids = [],
        $watermark = false,
    ): void {
        $max_sort = Media::where([
            'mediaable_type' => $modelClass,
            'mediaable_id' => $model->id,
        ])->max('sort_order');

        foreach ($files as $file) {
            $max_sort += 1;
            $path = '';
            $original_file_name = '';
            if (! empty($media_ids)) {
                $old_medias = Media::whereIn('id', $media_ids)->get();
                if ($old_medias->count()) {
                    $max_sort = $old_medias->first()->sort_order;
                }
                foreach ($old_medias as $media) {
                    FileService::unlinkFile($media->name, true, $media->s3_check ? 's3' : 'public');
                }

                Media::whereIn('id', $media_ids)->forceDelete();
            }

            if ('image' === $file['type']) {
                $image_file = $file['file'];
                $original_file_name = $image_file->getClientOriginalName();
                $local_path = $type . '/' . $model->id;
                if ($thumbnail) {
                    $image_file_thumbnail = self::imageResize($image_file, 300, 300, $watermark);
                    $file_name = Carbon::now()->timestamp . '_' . $type . '_' . $model->id . '_' . $original_file_name . '_thumbnail.' . $image_file->getClientOriginalExtension();

                    // $path = FileService::uploadFile($local_path, $image_file_thumbnail, $file_name, !empty($file['is_s3']) ? 's3' : 'public');
                    $path = FileService::uploadFile($local_path, $image_file_thumbnail, $file_name, 's3');
                    $file_name_with_path = $local_path . '/' . $file_name;

                    $payload = [
                        'name' => $file_name_with_path,
                        'path' => $file_name_with_path,
                        'type' => $file['type'],
                        'sort_order' => $max_sort,
                        'display_name' => $original_file_name,
                        'is_thumbnail' => true,
                        's3_check' => true,
                    ];
                    $model->medias()->create($payload);
                }
                $file_name = Carbon::now()->timestamp . '_' . $type . '_' . $model->id . '_' . $original_file_name . '.' . $image_file->getClientOriginalExtension();
                if ($watermark) {
                    $image_file = self::applyTextWatermark($image_file, 'wisewheels.com.pk');
                }

                $path = FileService::uploadFile($local_path, $image_file, $file_name);

                $file_name_with_path = $local_path . '/' . $file_name;
            }

            if ('video' === $file['type']) {
                $path = $file['url'];
                $file_name = Carbon::now()->timestamp . '_' . $type . '_' . $model->id;
                $file_name_with_path = $original_file_name = $file_name;
            }

            $media_type = $file['type'];
            $display_name = $original_file_name;

            if ('copy' === $file['type']) {
                $medias = Media::whereIn('id', $file['media_ids'])->get();
                foreach ($medias as $media) {
                    $file_name_with_path = $media->name;
                    $path = $media->path;
                    $media_type = $media->type;
                    $display_name = $media->display_name;
                }
            }


            $payload = [
                'name' => $file_name_with_path,
                'path' => $file_name_with_path,
                'type' => $media_type,
                'sort_order' => $max_sort,
                'display_name' => $display_name,
            ];
            $model->medias()->create($payload);
        }
    }

    public static function imageResize($file, $width = 300, $height = 300, $watermark = false)
    {
        $image = Image::read($file)
            ->resize($width, $height, function ($constraint): void {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

        if ($watermark) {
            $image->text('wisewheels.com.pk', $image->width() - 10, $image->height() - 10, function ($font): void {
                $font->size(16);
                $font->color('rgba(255,255,255,0.5)');
                $font->align('right');
                $font->valign('bottom');
            });
        }

        $extension = $file->getClientOriginalExtension();
        $tempPath = tempnam(sys_get_temp_dir(), 'img_') . '.' . $extension;

        $image->save($tempPath);

        return new UploadedFile(
            $tempPath,
            $file->getClientOriginalName(),
            $file->getMimeType(),
            null,
            true,
        );
    }


    public static function createFilePayload($files): array
    {
        $returned_files = [];
        foreach ($files as $key => $file) {
            $returned_files[$key]['type'] = 'image';
            $returned_files[$key]['file'] = $file;
        }

        return $returned_files;
    }

    public static function deleteModelImages($model, $media_ids = []): void
    {
        foreach ($model->medias as $media) {
            FileService::unlinkFile($media->name, true, $media->s3_check ? 's3' : 'public');
        }

        $model->medias()->delete();
    }

    private static function applyTextWatermark($file, string $text = 'wisewheels.com.pk')
    {
        $image = Image::read($file);

        $fontSize = max(40, min($image->width(), $image->height()) * 0.05);
         $image->text(
            $text,
            (int) round($image->width() / 2),
            (int) round($image->height() / 2),
            function ($font): void {
                $font->size(36);
                $font->color('rgba(255, 255, 255, 0.5)');
                $font->align('center');
                $font->valign('middle');
                $font->file(public_path('fonts/Inter.ttf'));
            }
        );

        // Save to temp file
        $extension = $file->getClientOriginalExtension();
        $tempPath = tempnam(sys_get_temp_dir(), 'wm_') . '.' . $extension;

        $image->save($tempPath);

        return new UploadedFile(
            $tempPath,
            $file->getClientOriginalName(),
            $file->getMimeType(),
            null,
            true,
        );
    }
}
