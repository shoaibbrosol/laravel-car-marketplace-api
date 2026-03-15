<?php

namespace App\Http\Requests\Admin\v1\Departments;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatchActiveDefaultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_ids' => ['required', 'array', 'min:1'],
            'department_ids.*' => [
                'integer',
                'exists:departments,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default'])
            ],
        ];
    }
}
