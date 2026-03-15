<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class HomeSearchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'filter.search' => ['nullable', 'string'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ];
    }

    /**
     * Get the validated search term.
     */
    public function getSearchTerm(): string
    {
        return trim((string) ($this->input('filter.search') ?? ''));
    }

    /**
     * Get the validated limit.
     */
    public function getLimit(): int
    {
        return (int) ($this->integer('limit') ?: 100);
    }
}
