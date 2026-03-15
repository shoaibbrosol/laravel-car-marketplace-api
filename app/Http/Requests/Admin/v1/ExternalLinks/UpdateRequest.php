<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\ExternalLinks;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'link' => ['sometimes', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'author' => ['nullable', 'string', 'max:255'],
            'media_url' => ['nullable', 'string', 'max:1000'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4', 'max:10240'],
            'source' => ['nullable', 'string', 'max:255'],
            'channel_name' => ['nullable', 'string', 'max:255'],
            'channel_url' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function payload(): array
    {
        return $this->validated();
    }
}
