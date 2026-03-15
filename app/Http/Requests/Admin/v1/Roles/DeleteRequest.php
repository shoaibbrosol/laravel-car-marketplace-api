<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Roles;

use Illuminate\Foundation\Http\FormRequest;

class DeleteRequest extends FormRequest
{
    /**
     * Determine if the role is authorized to make this request.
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
            'role_id' => ['required', 'array'],
            'role_id.*' => ['integer', 'exists:roles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'Please provide at least one role to delete.',
            'role_id.array' => 'Role IDs must be an array.',
            'role_id.*.integer' => 'Each role ID must be an integer.',
            'role_id.*.exists' => 'One or more selected roles do not exist.',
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
