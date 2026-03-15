<?php

namespace App\Http\Requests\Otp;

use App\Http\Payloads\Otp\VerifyOtpPayload;
use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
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
            'id' => 'required|exists:users,id',
            'otp' => 'required|min:6|max:6',
            'type' => 'required|string',
            'is_forgot_password' => 'boolean',
            'signup_type' => 'nullable|string',
        ];
    }

    public function payload() : VerifyOtpPayload {
        return new VerifyOtpPayload(
            id: $this->id,
            otp: $this->otp,
            type: $this->type,
            is_forgot_password: $this->is_forgot_password,
            signup_type: $this->signup_type,
        );
    }
}
