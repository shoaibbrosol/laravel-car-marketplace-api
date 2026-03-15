<?php

namespace App\Http\Requests\Admin\v1\Categories;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Categories\CreateCategoryPayload;
use App\Enums\Admin\v1\CategoryStatus;
use Illuminate\Validation\Rule;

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
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'slug'       => ['required', 'string', 'max:255', 'unique:categories,slug'],
            'icon'       => ['nullable', 'string', 'max:255'],
            'status'     => ['nullable', Rule::in(array_column(CategoryStatus::cases(), 'value'))],
            'is_default' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'department_id' => ['required', 'exists:departments,id'],
        ];
    }

    /**
     * Get the payload for creating a category.
     *
     * @return CreateCategoryPayload
     */
    public function payload(): CreateCategoryPayload
    {
        return new CreateCategoryPayload( 
            name: $this->input('name'),
            displayName: $this->input('display_name'),
            description: $this->input('description'),
            slug: $this->input('slug'),
            icon: $this->input('icon'),
            status: CategoryStatus::from($this->input('status')),
            isDefault: $this->input('is_default', false),
            sortOrder: $this->input('sort_order', 0),
            departmentId: $this->input('department_id')
        );
    }
}
