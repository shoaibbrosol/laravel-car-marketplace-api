<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Makes;

use Illuminate\Foundation\Http\FormRequest;

final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255' , 'unique:makes,name'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'slug' => ['required', 'string', 'max:255', 'unique:makes,slug'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'is_default' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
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
