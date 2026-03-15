<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Variants;

use App\Http\Payloads\Admin\v1\Variants\UpdateVariantPayload;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class UpdateVariantAction
{
    public function handle(Variant $variant, UpdateVariantPayload $payload): Variant
    {
        return DB::transaction(function () use ($variant, $payload) {
            $originalModelId = (int) $variant->model_id;
            $updates = [];

            if ($payload->title !== null) {
                $updates['name'] = $payload->title;
            }
            if ($payload->slug !== null) {
                $updates['slug'] = Str::slug($payload->slug);
            }
            if ($payload->price !== null) {
                $updates['price'] = $payload->price;
            }
            if ($payload->currency !== null) {
                $updates['currency'] = $payload->currency;
            }
            if ($payload->status !== null) {
                $updates['status'] = $payload->status;
            }
            if ($payload->launchYear !== null) {
                $updates['launch_year'] = $payload->launchYear;
            }
            if ($payload->isActive !== null) {
                $updates['is_active'] = $payload->isActive;
            }
            if ($payload->isDefault !== null) {
                $updates['is_default'] = $payload->isDefault;
            }
            if ($payload->subCategoryId !== null) {
                $updates['sub_category_id'] = $payload->subCategoryId;
            }

            // Handle model change and sort order logic
            $newModelId = $payload->modelId !== null ? (int) $payload->modelId : $originalModelId;
            $sortOrder = $payload->sortOrder; // may be null

            if ($newModelId !== $originalModelId) {
                // Moving variant to a new model scope
                $updates['model_id'] = $newModelId;
                if ($sortOrder === null) {
                    // Assign max+1 within new model
                    $max = (int) Variant::query()->where('model_id', $newModelId)->max('sort_order');
                    $updates['sort_order'] = $max + 1;
                } else {
                    // Swap/shift within new model
                    $finalSort = $this->applyScopedSortOrder(newModelId: $newModelId, current: null, newSort: $sortOrder);
                    $updates['sort_order'] = $finalSort;
                }
            } elseif ($sortOrder !== null) {
                // Same model, apply swap/shift within current model
                if ($sortOrder !== (int) $variant->sort_order) {
                    $finalSort = $this->applyScopedSortOrder(newModelId: $originalModelId, current: (int) $variant->sort_order, newSort: $sortOrder);
                    $updates['sort_order'] = $finalSort;
                }
            }

            if (! empty($updates)) {
                $variant->fill($updates);
                $variant->save();

                activity()
                    ->performedOn($variant)
                    ->causedBy(auth()->user())
                    ->useLog('variant_updated')
                    ->withProperties(['method' => 'variant_updated', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has updated the variant ' . $variant->name);
            }

            return $variant;
        });
    }

    private function applyScopedSortOrder(int $newModelId, ?int $current, int $newSort): int
    {
        // Determine max within scope
        $max = (int) Variant::query()->where('model_id', $newModelId)->max('sort_order');
        if ($newSort > $max) {
            $newSort = $max + 1;
        }

        if ($current === null) {
            // Creating-in-scope or moving into scope: shift all >= newSort up by 1
            Variant::query()
                ->where('model_id', $newModelId)
                ->where('sort_order', '>=', $newSort)
                ->increment('sort_order');
            return $newSort;
        }

        if ($newSort === $current) {
            return $current;
        }

        if ($newSort < $current) {
            // shift up [newSort, current-1]
            Variant::query()
                ->where('model_id', $newModelId)
                ->whereBetween('sort_order', [$newSort, $current - 1])
                ->increment('sort_order');
        } else {
            // shift down [current+1, newSort]
            Variant::query()
                ->where('model_id', $newModelId)
                ->where('sort_order', '>', $current)
                ->where('sort_order', '<=', $newSort)
                ->decrement('sort_order');
        }

        return $newSort;
    }
}
