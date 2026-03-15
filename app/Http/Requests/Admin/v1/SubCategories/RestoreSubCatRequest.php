<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\SubCategories;

use Illuminate\Foundation\Http\FormRequest;

class RestoreSubCatRequest extends FormRequest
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
            'subcat_id' => ['required', 'array'],
            'subcat_id.*' => ['integer', 'exists:sub_categories,id'],
        ];
    }
}
