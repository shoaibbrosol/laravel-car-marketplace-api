<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Categories;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PatchActiveDefaultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => [
                'integer',
                'exists:categories,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default'])
            ],
        ];
    }
}
