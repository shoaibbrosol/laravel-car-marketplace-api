<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Models;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Models\UpdateModelPayload;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $model = $this->route('model')?->id;

        return [
            'name' => ['sometimes', 'string', 'max:255',
                        Rule::unique('models', 'name')->ignore($model)],
            'display_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'detail_description' => ['sometimes', 'nullable', 'string'],
            'slug' => [
                'sometimes',
                'string',
                'max:255'
            ],
            'icon' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],
            'year' => ['sometimes', 'string'],
            'make_id' => ['sometimes', 'integer', 'exists:makes,id'],
            'sub_category_ids' => ['sometimes', 'array'],
            'sub_category_ids.*' => ['integer', 'exists:sub_categories,id'],
        ];
    }

    public function payload(): UpdateModelPayload
    {
        return new UpdateModelPayload(
            id: (int) $this->route('model')->id,
            name: $this->input('name'),
            displayName: $this->input('display_name'),
            description: $this->input('description'),
            detailDescription: $this->input('detail_description'),
            slug: $this->input('slug'),
            icon: $this->input('icon'),
            isDefault: $this->has('is_default') ? (bool) $this->input('is_default') : null,
            isActive: $this->has('is_active') ? (bool) $this->input('is_active') : null,
            sortOrder: $this->has('sort_order') ? (int) $this->input('sort_order') : null,
            yearId: $this->has('year') ? $this->input('year') : null,
            makeId: $this->has('make_id') ? (int) $this->input('make_id') : null,
            subCategoryIds: $this->has('sub_category_ids') ? (array) $this->input('sub_category_ids', []) : null,
        );
    }
}
