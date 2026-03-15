<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Variants;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Consider guarding with policies/abilities later
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['string', 'distinct'], // expecting ULIDs
            'fields' => ['required', 'array', 'min:1'],
            'fields.is_active' => ['sometimes', 'boolean'],
            'fields.is_default' => ['sometimes', 'boolean'],
            'fields.sort_order' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
