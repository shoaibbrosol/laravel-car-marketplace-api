<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Attributes;

use App\Enums\Admin\v1\AttributeType;
use App\Models\Attribute;

final readonly class UpdateAttributeFlagsAction
{
    /**
     * @param array<string,mixed> $payload
     */
    public function handle(Attribute $attribute, array $payload): Attribute
    {
        $data = [];

        if (array_key_exists('is_active', $payload)) {
            $data['is_active'] = (bool) $payload['is_active'];
        }
        if (array_key_exists('is_default', $payload)) {
            $data['is_default'] = (bool) $payload['is_default'];
        }
        if (array_key_exists('is_specification', $payload)) {
            $isSpec = (bool) $payload['is_specification'];
            $data['type'] = $isSpec ? AttributeType::SPECIFICATION->value : AttributeType::FEATURE->value;
        }

        if (! empty($data)) {
            $attribute->update($data);
        }

        return $attribute->fresh();
    }
}
