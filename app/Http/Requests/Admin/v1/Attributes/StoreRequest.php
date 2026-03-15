<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Attributes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Admin\v1\AttributeType;
use App\Enums\Admin\v1\SectionType;
use App\Enums\Admin\v1\EngineTypes;
use App\Models\Attribute;
use Illuminate\Support\Facades\DB;
use App\Http\Payloads\Admin\v1\Attributes\CreateAttributePayload;

final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null; // Protected by auth middleware
    }

    public function rules(): array
    {
        $inputTypes = ['select', 'checkbox', 'text', 'textarea', 'number', 'multiselect'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:attributes,slug'],
            'input_type' => ['required', 'string', Rule::in($inputTypes)],
            'field_length' => [
                Rule::requiredIf(fn () => in_array($this->input('input_type'), ['text', 'textarea'])),
                'nullable', 'integer', 'min:1', 'max:65535'
            ],
            'is_default' => ['sometimes', 'boolean'],
            'is_required' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'type' => ['nullable', Rule::in(array_column(AttributeType::cases(), 'value'))],
            'section_type' => ['nullable', Rule::in(array_column(SectionType::cases(), 'value'))],
            'engine_type_excluded' => ['nullable', Rule::in(array_column(EngineTypes::cases(), 'value'))],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            // Accept multiple subcategory IDs
            'sub_category_ids' => ['required', 'array', 'min:1'],
            'sub_category_ids.*' => ['integer', 'distinct', 'exists:sub_categories,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $subCategoryIds = (array) $this->input('sub_category_ids', []);
            $name = (string) $this->input('name');
            $group = (string) $this->input('section_type');

            if (!empty($subCategoryIds) && $name && $group) {
                // Check duplicate attribute name in any of the selected subcategories within the same group (section)
                $exists = DB::table('sub_category_attributes as sca')
                    ->join('attributes as a', 'a.id', '=', 'sca.attribute_id')
                    ->whereIn('sca.sub_category_id', $subCategoryIds)
                    ->where('a.name', $name)
                    ->where('a.section_type', $group)
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('name', __('Attribute with this name already exists in one of the selected groups.'));
                }
            }
        });
    }

    public function payload(): CreateAttributePayload
    {
        return new CreateAttributePayload(
            name: (string) $this->input('name'),
            inputType: (string) $this->input('input_type'),
            fieldLength: $this->input('field_length') !== null ? (int) $this->input('field_length') : null,
            isDefault: (bool) $this->boolean('is_default'),
            isRequired: $this->input('is_required') !== null ? (bool) $this->input('is_required') : null,
            type: $this->input('type'),
            sectionType: $this->input('section_type'),
            engineTypeExcluded: $this->input('engine_type_excluded'),
            sortOrder: $this->input('sort_order') !== null ? (int) $this->input('sort_order') : null,
            isActive: $this->input('is_active') !== null ? (bool) $this->boolean('is_active') : null,
            slug: $this->input('slug'),
            subCategoryIds: array_map('intval', (array) $this->input('sub_category_ids', [])),
        );
    }
}
