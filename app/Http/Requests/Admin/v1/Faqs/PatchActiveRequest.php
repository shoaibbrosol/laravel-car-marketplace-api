<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Faqs;

use Illuminate\Foundation\Http\FormRequest;

final class PatchActiveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faq_ids' => ['required', 'array', 'min:1'],
            'faq_ids.*' => ['integer', 'exists:faqs,id'],
            'action' => ['required', 'in:active,in-active'],
        ];
    }
}
