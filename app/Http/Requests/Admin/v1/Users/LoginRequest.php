<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Users\LoginUserPayload;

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
            'email'    => ['required_if:signup_type,email', 'nullable', 'email'],
            'phone_number'    => ['required_if:signup_type,phone_number', 'nullable'],
            'password'    => ['required', 'string', 'min:8'],
            'device_id'    => 'required|string|max:255',
            'device_name'  => 'nullable|string|max:255',
            'remember_me' => 'nullable|boolean',
            'signup_type' => 'required'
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
            email: $this->input('email'),
            phone_number: $this->input('phone_number'),
            signup_type: $this->input('signup_type'),
            password: $this->input('password'),
            device_id: $this->input('device_id'),
            device_name: $this->input('device_name'),
            remember_me: $this->input('remember_me')
        );
    }
}
