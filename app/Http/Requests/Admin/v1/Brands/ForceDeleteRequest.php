<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Brands;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Brands\DeleteBrandPayload;

final class ForceDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'array'],
            'brand_id.*' => ['integer', 'exists:brands,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Please provide at least one brand to delete.',
            'brand_id.array' => 'brand IDs must be an array.',
            'brand_id.*.integer' => 'Each brand ID must be an integer.',
            'brand_id.*.exists' => 'One or more selected brands do not exist.',
        ];
    }

    public function payload(): DeleteBrandPayload
    {
        return new DeleteBrandPayload(
            brand_id: $this->validated('brand_id', [])
        );
    }
}
