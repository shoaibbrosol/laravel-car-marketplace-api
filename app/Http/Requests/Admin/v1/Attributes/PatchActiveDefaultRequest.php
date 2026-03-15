<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Attributes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PatchActiveDefaultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attribute_ids' => ['required', 'array', 'min:1'],
            'attribute_ids.*' => [
                'integer',
                'exists:attributes,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default', 'required', 'not-required'])
            ],
        ];
    }
}
