<?php

namespace App\Http\Requests\Admin\v1\Generic;

use App\Enums\Admin\v1\SortOrderModels;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class GetNextSortOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust authorization logic as needed
    }

    public function rules(): array
    {
        return [
            'model_name' => ['required', new Enum(SortOrderModels::class)]
        ];
    }
}
