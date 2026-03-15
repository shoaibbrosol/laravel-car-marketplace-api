<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\AttributeValues;

use Illuminate\Foundation\Http\FormRequest;

final class BulkUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'attribute_values_ids' => ['required', 'array', 'min:1'],
            'attribute_values_ids.*' => ['integer', 'distinct'],
            'data' => ['required', 'array', 'min:1'],
            'data.sort_order' => ['sometimes', 'integer', 'min:0'],
            'data.is_active' => ['sometimes', 'boolean'],
            'data.is_default' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array{attribute_values_ids: array<int>, data: array<string,mixed>}
     */
    public function payload(): array
    {
        $data = collect((array) $this->input('data', []))
            ->only(['sort_order', 'is_active', 'is_default'])
            ->toArray();

        return [
            'attribute_values_ids' => array_values(array_unique(array_map('intval', (array) $this->input('attribute_values_ids', [])))),
            'data' => $data,
        ];
    }
}
