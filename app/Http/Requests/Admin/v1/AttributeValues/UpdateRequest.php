<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\AttributeValues;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Attribute;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $attributeValueId = $this->route('attributeValue')?->id ?? null;
        $attributeId = $this->route('attributeValue')?->attribute_id ?? null;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('attribute_values', 'name')
                    ->ignore($attributeValueId)
                    ->where(fn($q) => $q->where('attribute_id', (int) $attributeId)),
            ],
            'slug' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('attribute_values', 'slug')
                    ->ignore($attributeValueId)
                    ->where(fn($q) => $q->where('attribute_id', (int) $attributeId)),
            ],
            'value' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('attribute_values', 'value')
                    ->ignore($attributeValueId)
                    ->where(fn($q) => $q->where('attribute_id', (int) $attributeId)),
            ],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }

    protected function withValidator($validator): void
    {
        $validator->after(function ($v) {
            // Determine the attribute for this value (route model binding)
            $attributeId = $this->route('attributeValue')?->attribute_id;
            if ($attributeId) {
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

    /**
     * @return array<string,mixed>
     */
    public function payload(): array
    {
        return collect($this->only(['name', 'slug', 'value', 'sort_order', 'is_active', 'is_default', 'attribute_id']))
            ->filter(fn($v) => $v !== null)
            ->toArray();
    }
}
