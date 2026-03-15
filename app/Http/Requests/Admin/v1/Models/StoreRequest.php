<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Models;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Models\CreateModelPayload;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:models,name'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'detail_description' => ['nullable', 'string'],
            'slug'       => ['required', 'string', 'max:255', 'unique:models,slug'],
            'icon'       => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'year' => ['required', 'string'],
            'make_id' => ['required', 'integer', 'exists:makes,id'],
            'sub_category_ids' => ['sometimes', 'array'],
            'sub_category_ids.*' => ['integer', 'exists:sub_categories,id'],
        ];
    }

    public function payload(): CreateModelPayload
    {
        return new CreateModelPayload(
            name: $this->input('name'),
            displayName: $this->input('display_name'),
            description: $this->input('description'),
            detailDescription: $this->input('detail_description'),
            slug: $this->input('slug'),
            icon: $this->input('icon'),
            isDefault: (bool)$this->input('is_default', false),
            isActive: (bool)$this->input('is_active', true),
            sortOrder: (int)$this->input('sort_order', 0),
            yearId: $this->input('year'),
            makeId: (int)$this->input('make_id'),
            subCategoryIds: (array)$this->input('sub_category_ids', []),
        );
    }
}
