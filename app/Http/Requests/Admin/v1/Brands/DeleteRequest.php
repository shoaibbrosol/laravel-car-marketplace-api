<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Brands;

use Illuminate\Foundation\Http\FormRequest;

class DeleteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled by the controller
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

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Please provide at least one brand to delete.',
            'brand_id.array' => 'Brand IDs must be an array.',
            'role_id.*.integer' => 'Each role ID must be an integer.',
            'brand_id.*.exists' => 'One or more selected brands do not exist.',
        ];
    }

    /**
     * Convert the validated request data into a simple payload.
     */
    public function payload(): array
    {
        return $this->validated();
    }
}
