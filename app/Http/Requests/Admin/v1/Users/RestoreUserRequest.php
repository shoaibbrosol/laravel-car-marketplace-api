<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Users;

use Illuminate\Foundation\Http\FormRequest;

class RestoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
        //return $this->user()?->can('isAdmin');
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'array'],
            'user_id.*' => ['integer', 'exists:users,id'],
        ];
    }
}
