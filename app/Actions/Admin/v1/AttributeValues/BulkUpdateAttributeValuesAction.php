<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\AttributeValues;

use App\Http\Payloads\Admin\v1\AttributeValues\BulkUpdateAttributeValuesPayload;
use App\Models\AttributeValue;
use App\Services\SortOrderService;
use Illuminate\Support\Facades\DB;

final readonly class BulkUpdateAttributeValuesAction
{
    public function handle(BulkUpdateAttributeValuesPayload $payload): int
    {
        $ids = array_values(array_unique(array_map('intval', $payload->attributeValuesIds)));
        $fields = $payload->data;

        if (empty($ids) || empty($fields)) {
            return 0;
        }

        $values = AttributeValue::query()->whereIn('id', $ids)->get();
        if ($values->isEmpty()) {
            return 0;
        }

        $updatedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($values as $value) {
                $update = [];
                foreach ([
                    'name','slug','value','is_active','is_default','sort_order'
                ] as $key) {
                    if (array_key_exists($key, $fields)) {
                        $update[$key] = $fields[$key];
                    }
                }

                // Handle sort order swapping like attributes
                if (array_key_exists('sort_order', $update) && $update['sort_order'] !== null) {
                    $result = SortOrderService::handleSortOrder(
                        AttributeValue::class,
                        (int) $update['sort_order'],
                        (int) ($value->sort_order ?? 0)
                    );
                    $update['sort_order'] = (int) ($result['newSortOrder'] ?? $update['sort_order']);
                }

                if (!empty($update)) {
                    $value->fill($update);
                    $value->save();
                    $updatedCount++;

                    activity()
                    ->performedOn($value)
                    ->causedBy(auth()->user())
                    ->useLog('attribute_value_updated')
                    ->withProperties(['method' => 'attribute_value_updated', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has updated the attribute value: ' . $value->name);

                }

                // If setting this as default, unset others in the same attribute
                if (array_key_exists('is_default', $update) && (bool) $update['is_default'] === true) {
                    AttributeValue::query()
                        ->where('attribute_id', $value->attribute_id)
                        ->where('id', '!=', $value->id)
                        ->update(['is_default' => false]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $updatedCount;
    }
}
