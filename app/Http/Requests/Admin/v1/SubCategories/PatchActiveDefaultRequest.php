<?php

namespace App\Http\Requests\Admin\v1\SubCategories;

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
            'subcategory_ids' => ['required', 'array', 'min:1'],
            'subcategory_ids.*' => [
                'integer',
                'exists:sub_categories,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default'])
            ],
        ];
    }
}
