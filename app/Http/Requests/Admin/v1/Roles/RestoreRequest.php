<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Roles;

use Illuminate\Foundation\Http\FormRequest;
class RestoreRequest extends FormRequest
{
    /**
     * Determine if the role is authorized to make this request.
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
            'role_id' => ['required', 'array', 'min:1'],
            'role_id.*' => ['integer', 'exists:roles,id'],
        ];
    }
}
