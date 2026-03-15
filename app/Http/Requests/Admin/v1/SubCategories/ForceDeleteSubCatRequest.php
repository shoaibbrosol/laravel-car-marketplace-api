<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\SubCategories;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\SubCategories\DeleteSubCategoryPayload;

final class ForceDeleteSubCatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subcat_id' => ['required', 'array'],
            'subcat_id.*' => ['integer', 'exists:sub_categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'subcat_id.required' => 'Please provide at least one sub category to delete.',
            'subcat_id.array' => 'Sub Category IDs must be an array.',
            'subcat_id.*.integer' => 'Each Sub Category ID must be an integer.',
            'subcat_id.*.exists' => 'One or more selected sub categories do not exist.',
        ];
    }

    public function payload(): DeleteSubCategoryPayload
    {
        return new DeleteSubCategoryPayload(
            subcat_id: $this->validated('subcat_id', [])
        );
    }
}
