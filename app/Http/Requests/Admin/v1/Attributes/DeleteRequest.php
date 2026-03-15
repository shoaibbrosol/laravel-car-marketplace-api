<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Attributes;

use Illuminate\Foundation\Http\FormRequest;

class DeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Support both keys: attribute_ids and attribute_id (alias)
            'attribute_ids' => ['sometimes', 'array'],
            'attribute_ids.*' => ['integer', 'exists:attributes,id'],
            'attribute_id' => ['sometimes', 'array'],
            'attribute_id.*' => ['integer', 'exists:attributes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'attribute_ids.array' => 'Attribute IDs must be an array.',
            'attribute_ids.*.integer' => 'Each attribute ID must be an integer.',
            'attribute_ids.*.exists' => 'One or more selected attributes do not exist.',
            'attribute_id.array' => 'Attribute IDs must be an array.',
            'attribute_id.*.integer' => 'Each attribute ID must be an integer.',
            'attribute_id.*.exists' => 'One or more selected attributes do not exist.',
        ];
    }

    public function payload(): array
    {
        return $this->validated();
    }
}
