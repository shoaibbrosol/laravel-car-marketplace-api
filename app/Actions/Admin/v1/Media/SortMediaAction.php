<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Media;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\SortMediaPayload;
use App\Models\Media;
use Illuminate\Support\Facades\DB;

final readonly class SortMediaAction
{
    public function handle(SortMediaPayload $payload)
    {
        return DB::transaction(function () use ($payload) {
            foreach ($payload->media_ids as $key => $id) {
                Media::whereIn('id', $id)->update(['sort_order' => $key + 1]);
            }
        });
    }
}
