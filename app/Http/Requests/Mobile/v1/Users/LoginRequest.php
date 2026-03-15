<?php

declare(strict_types=1);

namespace App\Http\Requests\Mobile\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Mobile\v1\Users\LoginUserPayload;

class LoginRequest extends FormRequest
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
            'email' => [
                'nullable',
                'email',
                'required_without:phone_number',
            ],
            'password'    => ['required', 'string', 'min:8'],
            'device_id'    => 'required|string|max:255',
            'device_name'  => 'nullable|string|max:255',
            'phone_number' => [
                'nullable',
                'regex:/^\+?\d{10,20}$/',
                'required_without:email',
            ],
            'device_token' => 'nullable',
            'platform' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required_without' => 'Email is required if phone number is not provided.',
            'phone_number.required_without' => 'Phone number is required if email is not provided.',
        ];
    }

    /**
     * Get the payload for login a user.
     *
     * @return LoginUserPayload
     */
    public function payload(): LoginUserPayload
    {
        return new LoginUserPayload(
            email: $this->input('email') ?? '',
            password: $this->input('password'),
            device_id: $this->input('device_id') ?? '',
            device_name: $this->input('device_name') ?? 'Unknown Device',
            phone_number: $this->input('phone_number') ?? null,
            device_token: $this->input('device_token') ?? null,
            platform: $this->input('platform') ?? null,
        );
    }
}
