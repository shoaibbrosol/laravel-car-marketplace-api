<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Banks;

use Illuminate\Foundation\Http\FormRequest;

final class DeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required','array','min:1'],
            'ids.*' => ['integer','exists:banks,id'],
        ];
    }
}
