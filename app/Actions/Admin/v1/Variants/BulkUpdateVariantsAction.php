<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Variants;

use App\Http\Payloads\Admin\v1\Variants\BulkUpdateVariantsPayload;
use App\Models\Variant;
use App\Models\VehicleModel;
use Illuminate\Support\Facades\DB;

final readonly class BulkUpdateVariantsAction
{
    /**
     * @return array{results: array<int,array{id:string,status:string,reason?:string}>, allUpdated: bool, someRejected: bool}
     */
    public function handle(BulkUpdateVariantsPayload $payload): array
    {
        $ids = array_values(array_unique($payload->ids));
        $fields = (array) $payload->fields;

        $variants = Variant::query()
            ->whereIn('id', $ids)
            ->get();

        $foundById = $variants->keyBy('id');
        $results = [];

        DB::transaction(function () use ($ids, $fields, $foundById, &$results) {
            foreach ($ids as $id) {
                $variant = $foundById->get($id);
                if (! $variant) {
                    $results[] = ['id' => $id, 'status' => 'not_found'];
                    continue;
                }

                $updateData = [];
                // Toggle is_active
                if (array_key_exists('is_active', $fields)) {
                    $newActive = (bool) $fields['is_active'];
                    // Reject if parent model archived
                    $model = VehicleModel::query()->find($variant->model_id);
                    if ($newActive && $model && ! $model->is_active) {
                        $results[] = ['id' => $id, 'status' => 'rejected', 'reason' => 'Parent model is archived'];
                        continue;
                    }
                    $updateData['is_active'] = $newActive;
                }

                // Toggle is_default (multi-default allowed)
                if (array_key_exists('is_default', $fields)) {
                    $updateData['is_default'] = (bool) $fields['is_default'];
                }

                // Sort order swap/shift within same model
                if (array_key_exists('sort_order', $fields)) {
                    $newSort = (int) $fields['sort_order'];
                    if ($newSort < 1) {
                        $results[] = ['id' => $id, 'status' => 'rejected', 'reason' => 'Invalid sort_order'];
                        continue;
                    }
                    if ($newSort !== (int) $variant->sort_order) {
                        $finalSort = $this->applyScopedSortOrder($variant->model_id, (int) $variant->sort_order, $newSort);
                        $updateData['sort_order'] = $finalSort;
                    }
                }

                if (! empty($updateData)) {
                    $variant->fill($updateData);
                    $variant->save();
                }

                activity()
                    ->performedOn($variant)
                    ->causedBy(auth()->user())
                    ->useLog('variant_updated')
                    ->withProperties(['method' => 'variant_updated', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has updated the variant ' . $variant->name);

                $results[] = ['id' => $id, 'status' => 'updated'];
            }
        });

        $allUpdated = collect($results)->every(fn($r) => $r['status'] === 'updated');
        $someRejected = collect($results)->contains(fn($r) => in_array($r['status'], ['rejected','not_found'], true));

        return [
            'results' => $results,
            'allUpdated' => $allUpdated,
            'someRejected' => $someRejected,
        ];
    }

    private function applyScopedSortOrder(int $modelId, int $current, int $newSort): int
    {
        if ($newSort === $current) {
            return $current;
        }

        // Determine max within scope
        $max = (int) Variant::query()->where('model_id', $modelId)->max('sort_order');
        if ($newSort > $max) {
            $newSort = $max + 1;
        }

        if ($newSort < $current) {
            // shift up [newSort, current-1]
            Variant::query()
                ->where('model_id', $modelId)
                ->whereBetween('sort_order', [$newSort, $current - 1])
                ->increment('sort_order');
        } else {
            // shift down [current+1, newSort]
            Variant::query()
                ->where('model_id', $modelId)
                ->where('sort_order', '>', $current)
                ->where('sort_order', '<=', $newSort)
                ->decrement('sort_order');
        }

        return $newSort;
    }
}
