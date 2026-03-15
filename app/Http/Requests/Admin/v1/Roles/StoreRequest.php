<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Roles;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Roles\CreateRolePayload;


final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        //return $this->user()->can('authorization_roles.create');
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('roles', 'name')->whereNull('deleted_at'),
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
                'required', 'boolean'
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
    public function payload(): CreateRolePayload
    {
        return new CreateRolePayload( 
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
            'name.unique' => 'A role with this name already exists.',
        ];
    }
}
