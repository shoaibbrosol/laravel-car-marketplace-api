<?php

namespace App\Http\Requests\Admin\v1\Roles;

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
            'role_id' => ['required', 'array', 'min:1'],
            'role_id.*' => [
                'integer',
                'exists:roles,id'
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
            'role_id.required' => 'Please provide at least one role.',
            'role_id.array' => 'Role IDs must be an array.',
            'role_id.*.integer' => 'Each role ID must be an integer.',
            'role_id.*.exists' => 'One or more selected roles do not exist.',
        ];
    }

}
