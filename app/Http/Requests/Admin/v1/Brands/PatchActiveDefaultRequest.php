<?php

namespace App\Http\Requests\Admin\v1\Brands;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatchActiveDefaultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'array', 'min:1'],
            'brand_id.*' => [
                'integer',
                'exists:brands,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default'])
            ],
        ];
    }
}
