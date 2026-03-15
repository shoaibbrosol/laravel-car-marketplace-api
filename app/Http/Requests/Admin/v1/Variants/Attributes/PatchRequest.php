<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Variants\Attributes;

use Illuminate\Foundation\Http\FormRequest;

final class PatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attributes' => ['required','array','min:1'],
            'attributes.*.id' => ['required','integer','min:1'], // attribute_id
            // exact keys requested by user
            'attributes.*.attribue_value_ids' => ['nullable'], // int or array<int>
            'attributes.*.custum_value' => ['nullable'], // string|bool|numeric
            // tolerant aliases
            'attributes.*.values' => ['nullable'],
            'attributes.*.custom_value' => ['nullable'],
        ];
    }

    public function payload(): array
    {
        $attrs = collect($this->input('attributes', []))
            ->map(function ($row) {
                return [
                    'attribute_id' => (int)($row['id'] ?? 0),
                    'value_ids' => $row['attribue_value_ids'] ?? ($row['values'] ?? null),
                    'custom_value' => $row['custum_value'] ?? ($row['custom_value'] ?? null),
                ];
            })
            ->values()
            ->all();

        return [
            'attributes' => $attrs,
        ];
    }
}
