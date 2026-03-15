<?php
namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required_if:signup_type,email', 'nullable', 'email', 'exists:users,email'],
            'phone_number' => ['required_if:signup_type,phone_number', 'exists:users,phone_number'],
            'signup_type' => 'string'
        ];
    }

    public function messages(): array
    {
        return [
            'email.exists' => 'Email not registered.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone_number.exists' => 'phone_number not registered.',
            'phone_number.required' => 'phone_number is required.',
            'signup_type.required' => 'phone_number is required.',
        ];
    }
    
    public function authorize(): bool
    {
        return true;
    }
}
