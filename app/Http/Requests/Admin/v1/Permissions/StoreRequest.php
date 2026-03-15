<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Permissions;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Permissions\CreatePermissionPayload;


final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        //return $this->user()->can('authorization_permissions.create');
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
                Rule::unique('permissions', 'name')->where(function ($query) {
                    return $query->where('guard_name', $this->input('guard_name', 'api'));
                })->whereNull('deleted_at'),
            ],
            'module_name' => [
                'required',
                'string',
                'max:255',
            ],
            'sub_module_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'roles' => [
                'nullable',
                'array',
            ],
            'roles.*' => [
                'integer',
                'exists:roles,id',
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
                'nullable', 'string', 'max:255'
            ]
        ];
    }

    /**
     * Convert validated request into payload
     */
    public function payload(): CreatePermissionPayload
    {
        return new CreatePermissionPayload(  
            name: $this->validated('name'),
            title: $this->validated('title'),
            module_name: $this->validated('module_name'),
            sub_module_name: $this->validated('sub_module_name'),
            is_active: (bool) $this->validated('is_active'),
            is_default: (bool) $this->validated('is_default'),
            sort_order: $this->validated('sort_order'),
            guard_name: 'api',   
            roles: $this->validated('roles', []),
        );
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a valid permission name.',
            'name.unique' => 'A permission with this name already exists.',
        ];
    }
}
