<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Models;

use Illuminate\Foundation\Http\FormRequest;

final class ForceDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'model_ids' => ['required', 'array'],
            'model_ids.*' => ['integer', 'exists:models,id'],
        ];
    }
}
