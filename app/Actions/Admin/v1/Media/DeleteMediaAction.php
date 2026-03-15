<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Media;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\SortMediaPayload;
use App\Models\Media;
use App\Services\FileService;
use Illuminate\Support\Facades\DB;

final readonly class DeleteMediaAction
{
    public function handle(SortMediaPayload $payload)
    {
        return DB::transaction(function () use ($payload) {
            foreach ($payload->media_ids as $id) {
                $media = Media::select('name', 'type', 's3_check')->where('id', $id)->first();
                if ($media->type == 'image') {
                    FileService::unlinkFile($media->name, true, $media->s3_check ? 's3' : 'public');
                } 
                Media::where('id', $id)->forceDelete();
            }
        });
    }
}
