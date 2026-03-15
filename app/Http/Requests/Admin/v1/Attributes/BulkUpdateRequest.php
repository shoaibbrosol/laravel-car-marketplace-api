<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Attributes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Admin\v1\AttributeType;
use App\Enums\Admin\v1\SectionType;
use App\Enums\Admin\v1\EngineTypes;

final class BulkUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null; // Protected by auth middleware
    }

    public function rules(): array
    {
        $inputTypes = ['select', 'checkbox', 'text', 'textarea', 'number', 'radio', 'multiselect'];

        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required','integer', 'exists:attributes,id'],
            'fields' => ['required', 'array', 'min:1'],

            'fields.name' => ['sometimes', 'string', 'max:255'],
            'fields.slug' => ['sometimes', 'string', 'max:255'],
            'fields.input_type' => ['sometimes', 'string', Rule::in($inputTypes)],
            'fields.field_length' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'fields.type' => ['nullable', Rule::in(array_column(AttributeType::cases(), 'value'))],
            'fields.section_type' => ['nullable', Rule::in(array_column(SectionType::cases(), 'value'))],
            'fields.engine_type_excluded' => ['nullable', Rule::in(array_column(EngineTypes::cases(), 'value'))],
            'fields.is_active' => ['sometimes', 'boolean'],
            'fields.is_default' => ['sometimes', 'boolean'],
            'fields.is_required' => ['sometimes', 'boolean'],
            'fields.sort_order' => ['sometimes', 'integer', 'min:0'],
            'fields.sub_category_id' => ['sometimes', 'array', 'min:1'],
            'fields.sub_category_id.*' => ['integer', 'exists:sub_categories,id'],
        ];
    }

    public function payload(): array
    {
        $fields = (array) ($this->input('fields') ?? []);
        return [
            'ids' => (array) $this->input('ids', []),
            'fields' => $fields,
        ];
    }
}
