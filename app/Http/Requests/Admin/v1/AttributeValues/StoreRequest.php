<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\AttributeValues;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\AttributeValues\CreateAttributeValuePayload;
use Illuminate\Validation\Rule;
use App\Models\Attribute;

final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'attribute_id' => ['required', 'integer', 'exists:attributes,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('attribute_values', 'name')->where(fn ($q) => $q->where('attribute_id', (int) $this->input('attribute_id'))),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('attribute_values', 'slug')->where(fn ($q) => $q->where('attribute_id', (int) $this->input('attribute_id'))),
            ],
            'value' => [
                'required',
                'string',
                'max:255',
                Rule::unique('attribute_values', 'value')->where(fn ($q) => $q->where('attribute_id', (int) $this->input('attribute_id'))),
            ],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }

    protected function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $attributeId = (int) $this->input('attribute_id');
            if ($attributeId > 0) {
                $attribute = Attribute::query()->find($attributeId);
                if ($attribute) {
                    $disallowed = ['text','number','checkbox'];
                    if (in_array((string) $attribute->input_type, $disallowed, true)) {
                        $v->errors()->add('attribute_id', 'Attribute values cannot be associated with attributes of type: '.(string) $attribute->input_type);
                    }
                }
            }
        });
    }

    public function payload(): CreateAttributeValuePayload
    {
        return new CreateAttributeValuePayload(
            attributeId: (int) $this->input('attribute_id'),
            name: $this->input('name'),
            slug: $this->input('slug'),
            value: $this->input('value'),
            sortOrder: $this->input('sort_order') !== null ? (int) $this->input('sort_order') : null,
            isActive: (bool) $this->boolean('is_active', true),
            isDefault: (bool) $this->boolean('is_default', false),
        );
    }
}
