<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Users\DeleteUserPayload;

final class ForceDeleteUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'array'],
            'user_id.*' => ['integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Please provide at least one user to delete.',
            'user_id.array' => 'User IDs must be an array.',
            'user_id.*.integer' => 'Each User ID must be an integer.',
            'user_id.*.exists' => 'One or more selected users do not exist.',
        ];
    }

    public function payload(): DeleteUserPayload
    {
        return new DeleteUserPayload(
            user_id: $this->validated('user_id', [])
        );
    }
}
