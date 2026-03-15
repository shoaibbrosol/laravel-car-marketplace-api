<?php

namespace App\Http\Requests\Admin\v1\SubCategories;

use App\Http\Payloads\Admin\v1\SubCategories\UpdateSubCategoryPayload;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $subCategoryId = $this->route('sub_category')?->id;
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', Rule::unique('sub_categories')->ignore($subCategoryId)],
            'display_name' => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string'],
            'slug' => ['required', 'string', 'min:3', 'max:100', Rule::unique('sub_categories')->ignore($subCategoryId)],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'is_default' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer'],
            'category_id' => ['required', 'exists:categories,id'],
        ];

    }


    public function payload(): UpdateSubCategoryPayload
    {
        return new UpdateSubCategoryPayload(
            name: $this->input('name'),
            displayName: $this->input('display_name'),
            description: $this->input('description'),
            slug: $this->input('slug'),
            icon: $this->input('icon'),
            isActive: $this->input('is_active', true),
            isDefault: $this->input('is_default', false),
            sortOrder: $this->input('sort_order', 0),
            categoryId: $this->input('category_id')
        );

    }
}
