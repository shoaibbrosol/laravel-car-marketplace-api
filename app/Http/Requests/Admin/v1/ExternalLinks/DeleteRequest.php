<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\ExternalLinks;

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
            'external_link_id' => ['required', 'array', 'min:1'],
            'external_link_id.*' => ['integer', 'exists:external_links,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'external_link_id.required' => 'Please provide at least one external link to delete.',
            'external_link_id.array' => 'IDs must be an array.',
            'external_link_id.*.integer' => 'Each ID must be an integer.',
            'external_link_id.*.exists' => 'One or more selected external links do not exist.',
        ];
    }

    public function payload(): array
    {
        return $this->validated();
    }
}
