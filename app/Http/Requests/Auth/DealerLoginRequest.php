<?php

namespace App\Http\Requests\Auth;

use App\Http\Payloads\Auth\DealerLoginPayload;
use Illuminate\Foundation\Http\FormRequest;

class DealerLoginRequest extends FormRequest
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
            'dealer_id' => ['required', 'exists:users,id'],
            'device_id' => ['required']
        ];
    }

    public function payload(): DealerLoginPayload {
        return new DealerLoginPayload(
            dealer_id: $this->input('dealer_id'),
            device_id: $this->input('device_id'),
        );
    }
}
