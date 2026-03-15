<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Roles;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Roles\DeleteRolePayload;

final class ForceDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
            'role_id.array' => 'role IDs must be an array.',
            'role_id.*.integer' => 'Each role ID must be an integer.',
            'role_id.*.exists' => 'One or more selected roles do not exist.',
        ];
    }

    public function payload(): DeleteRolePayload
    {
        return new DeleteRolePayload(
            role_id: $this->validated('role_id', [])
        );
    }
}
