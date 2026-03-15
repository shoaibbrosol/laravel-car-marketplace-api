<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Media;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\CreateMediaPayload;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;

final readonly class CreateMediaAction
{
    public function handle(CreateMediaPayload $payload): object
    {
        return DB::transaction(function () use ($payload) {
            // Create Media
            $modelEnum = MediaModels::models[$payload->model] ?? null;
            $modelClass = $modelEnum['value'];

            if ( ! $modelClass || ! class_exists($modelClass)) {
                abort(400, "Invalid model type: {$payload->model}");
            }

            $model = $modelClass::with('medias')->findOrFail($payload->id);
            MediaService::createMedia($model, $payload->model, $payload->files, $modelClass, $modelEnum['thumbnail'], $payload->media_ids, $modelEnum['watermark']);
            $model->refresh()->load('medias');
            return $model;
        });
    }
}
