<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Media;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\Uploads3ImagePayload;

final readonly class Uploads3ImageAction
{
    public function handle(Uploads3ImagePayload $payload)
    {
        $mediaObject = MediaModels::models[$payload->model];
        $modelClass = $mediaObject['value'];

        if (! $modelClass || !class_exists($modelClass)) {
            abort(400, "Invalid model type: {$payload->model}");
        }

        $model = $modelClass::with('medias')->findOrFail($payload->id);
        $medias = $model->medias;
        dispatch(new \App\Jobs\Admin\v1\ImagesUploadToDisk($medias));
    }
}
