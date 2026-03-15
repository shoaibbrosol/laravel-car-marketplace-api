<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Roles;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Roles\UpdateRolePayload;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        //return $this->user()->can('authorization_roles.update');
        return true;
    }

    public function rules(): array
    {
        $roleId = $this->route('role')?->id;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('roles', 'name')->ignore($roleId),
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'permissions' => [
                'nullable',
                'array',
            ],
            'permissions.*' => [
                'integer',
                'exists:permissions,id',
            ],
            'is_active' => [
                'nullable', 'boolean'
            ],
            'is_default' => [
                'boolean'
            ],
            'sort_order' => [
                'nullable',
                'string'
            ],
            'title' => [
                'nullable', 'string', 'max:100'
            ],
        ];
    }

   /**
     * Convert validated request into payload
     */
    public function payload(): UpdateRolePayload
    {
        return new UpdateRolePayload(
            id: (int) $this->route('role')->id,   
            name: $this->validated('name'),
            description: $this->validated('description'),
            title : $this->validated('title'),
            is_active: (bool) $this->validated('is_active'),
            is_default: (bool) $this->validated('is_default'),
            sort_order: $this->validated('sort_order'),
            guard_name: 'api',   
            permissions: $this->validated('permissions', []),
        );
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a valid role name.',
            'name.unique' => 'This role name is already taken. Please choose another.',
        ];
    }
}
