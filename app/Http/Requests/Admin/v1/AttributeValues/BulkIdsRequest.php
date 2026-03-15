<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\AttributeValues;

use Illuminate\Foundation\Http\FormRequest;

final class BulkIdsRequest extends FormRequest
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
        ];
    }

    /**
     * @return array<int>
     */
    public function ids(): array
    {
        return array_values(array_unique(array_map('intval', (array) $this->input('attribute_values_ids', []))));
    }
}
