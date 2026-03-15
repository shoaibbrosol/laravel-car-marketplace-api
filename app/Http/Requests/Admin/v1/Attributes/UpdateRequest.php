<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Attributes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Admin\v1\AttributeType;
use App\Enums\Admin\v1\SectionType;
use App\Enums\Admin\v1\EngineTypes;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null; // Protected by auth middleware
    }

    public function rules(): array
    {
        $inputTypes = ['select', 'checkbox', 'text', 'textarea', 'number', 'radio', 'multiselect'];

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'slug' => [
                'sometimes', 'string', 'max:255',
                Rule::unique('attributes', 'slug')->ignore(
                    $this->route('attribute')?->id ?? $this->route('attribute')
                ),
            ],
            'input_type' => ['sometimes', 'string', Rule::in($inputTypes)],
            'field_length' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'is_required' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'type' => ['nullable', Rule::in(array_column(AttributeType::cases(), 'value'))],
            'section_type' => ['nullable', Rule::in(array_column(SectionType::cases(), 'value'))],
            'engine_type_excluded' => ['nullable', Rule::in(array_column(EngineTypes::cases(), 'value'))],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            // Optional: update subcategory associations
            'sub_category_ids' => ['sometimes', 'array'],
            'sub_category_ids.*' => ['integer', 'distinct', 'exists:sub_categories,id'],
        ];
    }

    public function payload(): array
    {
        return collect($this->only([
            'name', 'slug', 'input_type', 'field_length', 'is_default', 'is_active', 'type', 'section_type', 'engine_type_excluded', 'sort_order', 'sub_category_ids', 'is_required'
        ]))->filter(fn ($v) => $v !== null)->toArray();
    }
}
