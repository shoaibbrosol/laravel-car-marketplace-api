<?php

namespace App\Http\Requests\Admin\v1\SubCategories;

use App\Http\Payloads\Admin\v1\SubCategories\CreateSubCategoryPayload;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', Rule::unique('sub_categories')],
            'display_name' => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string'],
            'slug' => ['required', 'string', 'min:3', 'max:100', Rule::unique('sub_categories')],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'is_default' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    public function payload(): CreateSubCategoryPayload
    {
        // First, validate the request data
        $validated = $this->validated();

        // Create the payload with named parameters to ensure correct mapping
        return new CreateSubCategoryPayload(
            name: $validated['name'],
            displayName: $validated['display_name'],
            description: $validated['description'] ?? null,
            slug: $validated['slug'],
            icon: $validated['icon'] ?? null,
            is_active: (bool)($validated['is_active'] ?? true),
            isDefault: (bool)($validated['is_default'] ?? false),
            sortOrder: (int)($validated['sort_order'] ?? 0),
            categoryId: $validated['category_id']
        );
    }
}
