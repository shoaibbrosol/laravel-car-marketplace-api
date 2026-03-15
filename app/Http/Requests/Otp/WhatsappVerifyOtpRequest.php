<?php

declare(strict_types=1);

namespace App\Http\Requests\Otp;

use Illuminate\Foundation\Http\FormRequest;

final class WhatsappVerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_number' => ['required','string'],
            'otp' => ['required','digits:6'],
        ];
    }
}
