<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Users\CreateUserPayload;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Enums\Admin\v1\UserStatus;
use App\Enums\Admin\v1\UserRole;
use App\Rules\UniqueEmailWithRole;

class StoreRequest extends FormRequest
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
        $userId = $this->route('user')?->id; // or $this->user depending on route binding
        $roles = $this->input('roles', []); // roles[] array from request
        return [
            'name'         => 'required|string|max:255',
            'email'        => [
                                'required_if:signup_type,email',
                                'nullable',
                                'email',
                                 Rule::unique('users', 'email')
                                 ->ignore($userId)
                                  ->whereNull('deleted_at'),
                                        ],
            'password'     => [$this->isMethod('post') ? 'required' : 'nullable'],
            'roles' => [
                'nullable',
                'array',
            ],
            'roles.*' => [
                'integer',
                'exists:roles,id',
            ],
            'is_active'    => ['required', 'boolean'],
            'phone_number' => [
                'required_if:signup_type,phone_number',
                'nullable',
                Rule::unique('users', 'phone_number')->ignore($userId)->whereNull('deleted_at'),
            ],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
            'signup_type'  => [
                'required',
            ],
            'receive_marketing_emails' => [
                'nullable',
            ]
        ];
    }

    /**
     * Get the payload for creating a user.
     *
     * @return CreateUserPayload
     */
    public function payload(): CreateUserPayload
    {
        return new CreateUserPayload(
            name: $this->input('name'),
            email: $this->input('email'),
            password: $this->input('password'),
            roles: $this->validated('roles', []),
            is_active: (bool) $this->validated('is_active'),
            phone_number : $this->input('phone_number'),
            sort_order: $this->input('sort_order', 0),
            signup_type: $this->input('signup_type', 'email'),
            receive_marketing_emails: $this->input('receive_marketing_emails', 'email')
        );
    }

    public function messages(): array
    {
        return [
            'role.in' => __('Invalid role selected.'),
            'phone_number.regex' => __('Phone number must be between 10 and 15 digits.'),
        ];
    }
}
