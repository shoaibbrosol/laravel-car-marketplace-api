<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Brands;

use Illuminate\Foundation\Http\FormRequest;
class RestoreRequest extends FormRequest
{
    /**
     * Determine if the brand is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'array', 'min:1'],
            'brand_id.*' => ['integer', 'exists:brands,id'],
        ];
    }
}
