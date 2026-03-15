<?php

declare(strict_types=1);

namespace App\Http\Requests\Mobile\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Mobile\v1\Users\CreateUserPayload;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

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

        return [
            'name' => 'required|string|max:255',

            // Either email or phone_number must be present
            'email' => [
                'nullable',
                'required_without:phone_number',
                'email',
                Rule::unique('users', 'email')->ignore($userId),
            ],

            'phone_number' => [
                'nullable',
                'required_without:email',
                'regex:/^\+?\d{10,20}$/',
                Rule::unique('users', 'phone_number')->ignore($userId),
            ],

            'password' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'confirmed',
                Password::defaults(),
            ],

            'roles' => [
                'sometimes',
                'array',
            ],

            'roles.*' => [
                'integer',
                'exists:roles,id',
            ],

            'is_active' => ['sometimes', 'boolean'],

            'sort_order' => ['nullable', 'integer', 'min:0'],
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
            name: $this->input('name') ?? '',
            email: $this->input('email') ?? null,
            password: $this->input('password'),
            roles: $this->validated('roles', []) ?? [],
            is_active: (bool) $this->validated('is_active') ?? true,
            phone_number : $this->input('phone_number') ?? null,
            sort_order: $this->input('sort_order', 0) ?? 0,
            device_id: $this->input('device_id') ?? '',
            device_token: $this->input('device_token') ?? null,
            platform: $this->input('platform') ?? null,
            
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
