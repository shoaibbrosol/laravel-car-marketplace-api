<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Media;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Payloads\Admin\v1\Media\GetMediaPayload;
use App\Models\Media;

use function Clue\StreamFilter\fun;

final readonly class GetMediaAction
{
    public function handle(GetMediaPayload $payload)
    {
        $modelEnum = MediaModels::models[$payload->model] ?? null;
        $modelClass = $modelEnum['value'];
        if (! $modelClass || !class_exists($modelClass)) {
            abort(400, "Invalid model type: {$payload->model}");
        }

        $modelEntries = $modelClass::select('id', 'name')
        ->when(count($payload->ids), function ($q) use ($payload) {
            $q->whereIn('id', $payload->ids);
        })
        ->when(count($payload->ids) == 0, function ($q) use ($payload) {
            $q->limit(5);
        })
        ->orderBy('sort_order', 'desc')
        ->get();

        if ($modelEntries->count() == 0) {
            abort(404, "No entries found for this model");
        }

        $medias = [];
        foreach ($modelEntries as $entry) {
            $medias[$entry->name] = Media::select('id', 'display_name', 'path', 'type', 'sort_order', 'is_thumbnail')->where('mediaable_type', $modelClass)
            ->where('mediaable_id', $entry->id)
            ->where('is_thumbnail', 0)
            ->limit($modelEnum['thumbnail'] ? 10 : 5)
            ->orderBy('sort_order', 'desc')->get()->groupBy('display_name');
        }

        return $medias;
    }
}
