<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Variants;

use App\Http\Payloads\Admin\v1\Variants\CreateVariantPayload;
use App\Models\Variant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

final readonly class CreateVariantAction
{
    public function handle(CreateVariantPayload $payload): Variant
    {
        return DB::transaction(function () use ($payload) {
            // Normalize slug (lowercase, hyphenated); allow manual override but still normalize
            $slugSource = $payload->slug ?: $payload->title;
            $slug = Str::slug($slugSource);

            // Determine sort_order within the same model
            if ($payload->sortOrder === null) {
                $max = Variant::query()->where('model_id', $payload->modelId)->max('sort_order');
                $sortOrder = ($max ?? 0) + 1;
            } else {
                $sortOrder = $payload->sortOrder;
                // Apply swap/shift within same model scope
                Variant::query()
                    ->where('model_id', $payload->modelId)
                    ->where('sort_order', '>=', $sortOrder)
                    ->increment('sort_order');
            }

            $variant = Variant::create([
                'name' => $payload->title,
                'slug' => $slug,
                'price' => $payload->price,
                'currency' => $payload->currency,
                'description' => '',
                'status' => $payload->status,
                'launch_year' => $payload->launchYear,
                'is_active' => $payload->isActive,
                'is_default' => $payload->isDefault,
                'sort_order' => $sortOrder,
                'model_id' => $payload->modelId,
                'sub_category_id' => $payload->subCategoryId,
            ]);

            activity()
                ->performedOn($variant)
                ->causedBy(auth()->user())
                ->useLog('variant_created')
                ->withProperties(['method' => 'variant_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' has created the variant ' . $variant->name);
                
            return $variant;
        });
    }
}
