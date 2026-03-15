<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\AttributeValues;

use App\Models\AttributeValue;

final readonly class BulkRestoreAttributeValuesAction
{
    /**
     * @param array<int> $ids
     */
    public function handle(array $ids): int
    {
        // return AttributeValue::withTrashed()->whereIn('id', $ids)->restore();

        $values = AttributeValue::withTrashed()
            ->whereIn('id', $ids)
            ->get();

        $restoredCount = 0;

        foreach ($values as $value) {
            $value->restore();
            $restoredCount++;

            activity()
                ->performedOn($value)
                ->causedBy(auth()->user())
                ->useLog('attribute_value_restored')
                ->withProperties(['value_id' => $value->id])
                ->log(auth()->user()->name . ' has restored the attribute value with name: ' . $value->name);
        }

        return $restoredCount; // ✅ number of restored records

    }
}
