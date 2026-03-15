<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Attributes;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Attributes\DeleteAttributePayload;

class RestoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        
        return true;
    }

    public function rules(): array
    {
        return [
            'attribute_id' => ['required', 'array'],
            'attribute_id.*' => ['integer', 'exists:attributes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'attribute_id.required' => 'Please provide at least one attribute to restore.',
            'attribute_id.array' => 'Attribute IDs must be an array.',
            'attribute_id.*.integer' => 'Each attribute ID must be an integer.',
            'attribute_id.*.exists' => 'One or more selected attributes do not exist.',
        ];
    }

    public function payload(): DeleteAttributePayload
    {
        return new DeleteAttributePayload(
            attribute_id: $this->validated('attribute_id', []),
        );
    }
}
