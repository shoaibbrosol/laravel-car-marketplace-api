<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\AttributeValues;

use App\Models\AttributeValue;

final readonly class UpdateAttributeValueAction
{
    /**
     * @param array<string,mixed> $payload
     */
    public function handle(AttributeValue $value, array $payload): AttributeValue
    {
        $value->fill($payload);
        $value->save();

        // Ensure only one default per attribute: if this is default, unset others for same attribute
        if ((bool) ($value->is_default ?? false) === true) {
            AttributeValue::query()
                ->where('attribute_id', $value->attribute_id)
                ->where('id', '!=', $value->id)
                ->update(['is_default' => false]);
        }

         activity()
                ->performedOn($value)
                ->causedBy(auth()->user())
                ->useLog('attribute_value_updated')
                ->withProperties(['method' => 'attribute_value_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' updated attribute ' . $value->name);
        return $value->refresh();
    }
}
