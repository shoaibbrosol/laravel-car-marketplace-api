<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Banks;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255'],
            'processing_fee' => ['nullable','numeric','min:0'],
            'minimum_amount' => ['nullable','numeric','min:0'],
            'maximum_amount' => ['nullable','numeric','min:0'],
            'production_keys' => ['nullable','array'],
            'production_keys.*' => ['nullable'],
            'sandbox_keys' => ['nullable','array'],
            'sandbox_keys.*' => ['nullable'],
            'is_production' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_production' => filter_var($this->input('is_production', false), FILTER_VALIDATE_BOOLEAN),
            'is_active' => filter_var($this->input('is_active', true), FILTER_VALIDATE_BOOLEAN),
        ]);
    }
}
