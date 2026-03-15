<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Makes;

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
            'make_id' => ['required', 'array'],
            'make_id.*' => ['integer', 'exists:makes,id'],
        ];
    }
}
