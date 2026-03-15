<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Newsletter;

use Illuminate\Foundation\Http\FormRequest;

final class SubscribeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required','email','max:255'],
        ];
    }
}
