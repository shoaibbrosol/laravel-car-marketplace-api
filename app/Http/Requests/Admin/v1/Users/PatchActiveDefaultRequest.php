<?php

namespace App\Http\Requests\Admin\v1\Users;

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
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => [
                'integer',
                'exists:users,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active'])
            ],
        ];
    }
}
