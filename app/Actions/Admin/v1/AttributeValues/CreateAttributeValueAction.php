<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\AttributeValues;

use App\Models\AttributeValue;
use App\Http\Payloads\Admin\v1\AttributeValues\CreateAttributeValuePayload;
use App\Services\SortOrderService;

final readonly class CreateAttributeValueAction
{
    public function handle(CreateAttributeValuePayload $payload): AttributeValue
    {
        $attributeValue = AttributeValue::create($payload->toArray());

        // Ensure only one default per attribute: if this is default, unset others for same attribute
        if ((bool) ($attributeValue->is_default ?? false) === true) {
            AttributeValue::query()
                ->where('attribute_id', $attributeValue->attribute_id)
                ->where('id', '!=', $attributeValue->id)
                ->update(['is_default' => false]);
        }

         activity()
                ->performedOn($attributeValue)
                ->causedBy(auth()->user())
                ->useLog('attribute_value_created')
                ->withProperties(['method' => 'attribute_value_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' created attribute ' . $attributeValue->name);
        return $attributeValue;
    }
}


