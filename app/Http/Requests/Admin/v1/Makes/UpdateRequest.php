<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Makes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $makeId = $this->route('make');

        return [
            'name' => ['required', 'string', 'max:255' , Rule::unique('makes', 'name')->ignore($makeId),],
            'display_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'slug' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('makes', 'slug')->ignore($makeId)
            ],
            'icon' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],
            'sub_category_ids' => ['sometimes', 'array'],
            'sub_category_ids.*' => ['integer', 'exists:sub_categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'The make name has already been taken.',
            'slug.unique' => 'The make slug has already been taken.',
        ];
    }
}
