<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Models;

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
            'model_ids' => ['required', 'array', 'min:1'],
            'model_ids.*' => [
                'integer',
                'exists:models,id'
            ],
            'action' => [
                'required',
                'string',
                Rule::in(['active', 'in-active', 'default', 'not-default'])
            ],
        ];
    }
}
