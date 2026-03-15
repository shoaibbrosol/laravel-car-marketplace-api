<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Permissions;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Permissions\DeletePermissionPayload;

class RestoreRequest extends FormRequest
{
    /**
     * Determine if the permission is authorized to make this request.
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
            'permission_id' => ['required', 'array'],
            'permission_id.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'permission_id.required' => 'Please provide at least one permission to delete.',
            'permission_id.array' => 'Permission IDs must be an array.',
            'permission_id.*.integer' => 'Each permission ID must be an integer.',
            'permission_id.*.exists' => 'One or more selected permissions do not exist.',
        ];
    }

    /**
     * Convert the validated request data into a simple payload.
     */
    public function payload(): DeletePermissionPayload
    {
        return new DeletePermissionPayload(
            permission_id: $this->validated('permission_id', []),
        );
    }
}
