<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Quota;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Quota\CreateQuotaPayload;
use App\Services\MediaService;
use App\Services\QuotaService;

final readonly class CreateQuotaAction
{
    public function handle(CreateQuotaPayload $payload)
    {
        $files = MediaService::createFilePayload($payload->files);
        $payload = $payload->toArray();
        unset($payload['files']);

        $quota = QuotaService::addQuota($payload);

        $modelEnum = MediaModels::models['quota'] ?? null;
        $modelClass = $modelEnum['value'];

        if (! $modelClass || !class_exists($modelClass)) {
            abort(400, "Invalid model type: quota");
        }

        MediaService::createMedia($quota, "quota", $files, $modelClass, $modelEnum['thumbnail'], [], $modelEnum['watermark']);
        return $quota;
    }
}
