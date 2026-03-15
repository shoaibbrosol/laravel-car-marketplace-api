<?php

namespace App\Http\Requests\Admin\v1\Permissions;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatchActivetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'permission_id' => ['required', 'array', 'min:1'],
            'permission_id.*' => [
                'integer',
                'exists:permissions,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default'])
            ],
        ];
    }


    public function messages(): array
    {
        return [
            'permission_id.required' => 'Please provide at least one permission.',
            'permission_id.array' => 'Permission IDs must be an array.',
            'permission_id.*.integer' => 'Each permission ID must be an integer.',
            'permission_id.*.exists' => 'One or more selected permissions do not exist.',
        ];
    }

}
