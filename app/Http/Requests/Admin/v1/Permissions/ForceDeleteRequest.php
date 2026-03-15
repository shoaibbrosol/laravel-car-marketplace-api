<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Permissions;

use App\Http\Payloads\Admin\v1\Permissions\DeletePermissionPayload;
use Illuminate\Foundation\Http\FormRequest;

final class ForceDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'permission_id' => ['required', 'array'],
            'permission_id.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'permission_id.required' => 'Please provide at least one permission to delete.',
            'permission_id.array' => 'permission IDs must be an array.',
            'permission_id.*.integer' => 'Each permission ID must be an integer.',
            'permission_id.*.exists' => 'One or more selected permissions do not exist.',
        ];
    }

    public function payload(): DeletePermissionPayload
    {
        return new DeletePermissionPayload(
            permission_id: $this->validated('permission_id', [])
        );
    }
}
