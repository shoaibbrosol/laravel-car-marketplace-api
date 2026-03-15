<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\AttributeValues;

use App\Models\AttributeValue;
use Illuminate\Support\Facades\DB;

final readonly class BulkSoftDeleteAttributeValuesAction
{
    /**
     * @param array<int> $ids
     */
    public function handle(array $ids): int
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (empty($ids)) {
            return 0;
        }

        $affected = 0;

        foreach ($ids as $id) {
            $value = AttributeValue::query()->find($id);
            if (! $value) {
                continue;
            }

            DB::transaction(function () use ($value, &$affected) {
                $attrId = $value->attribute_id;
                $wasDefault = (bool) ($value->is_default ?? false);

                // Soft delete the value
                $value->delete();
                $affected++;

                activity()
                    ->performedOn($value)
                    ->causedBy(auth()->user())
                    ->useLog('attribute_value_deleted')
                    ->withProperties(['method' => 'attribute_value_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has deleted the attribute value with name: ' . $value->name);

                if ($wasDefault) {
                    // Promote another existing (non-deleted) value to default
                    $replacement = AttributeValue::query()
                        ->where('attribute_id', $attrId)
                        ->whereNull('deleted_at')
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->first();
                    if ($replacement) {
                        // Ensure it's the single default
                        AttributeValue::query()
                            ->where('attribute_id', $attrId)
                            ->update(['is_default' => false]);
                        $replacement->is_default = true;
                        $replacement->save();
                    }
                }
            });
        }

        //  activity()
        //         ->performedOn($value)
        //         ->causedBy(auth()->user())
        //         ->useLog('attribute_value_deleted')
        //         ->withProperties(['method' => 'attribute_value_deleted', 'status' => 'success'])
        //         ->log(auth()->user()->name . ' has perform bulk soft delete on attribute values.');

        return $affected;
    }
}
