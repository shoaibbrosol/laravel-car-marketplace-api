<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Permissions;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Permissions\UpdatePermissionPayload;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        //return $this->user()?->can('manage permissions');
        return true;
    }

    public function rules(): array
    {
        $permissionId = $this->route('permission')?->id;
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('permissions', 'name')->ignore($permissionId),
            ],
            'module_name' => [
                'nullable',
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
                'nullable', 'boolean'
            ],
            'is_default' => [
                'nullable', 'boolean'
            ],
            'sort_order' => [
                'nullable',
                'string'
            ],
            'title' => [
                'nullable',
                'string'
            ],
        ];
    }

    /**
     * Convert validated request into payload
     */
    public function payload(): UpdatePermissionPayload
    {
        return new UpdatePermissionPayload(  
            id: (int) $this->route('permission')->id, 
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
            'name.unique' => 'This permission name is already taken. Please choose another or Rename/Restore existing Permission.',
        ];
    }
}
