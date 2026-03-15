<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Payments;

use Illuminate\Foundation\Http\FormRequest;

final class AuctionSheetDetailPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return null !== $this->user(); // Protected by auth middleware
    }

    public function rules(): array
    {
        return [
            'auction_id' => ['required', 'string'],
            'phone_number' => ['required', 'string'],
            'cnic_number' => ['required', 'string'],
            'discount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'chassis_number.required' => 'Chassis number is required',
            'auction_id.required' => 'Auction ID is required',
            'phone_number.required' => 'Phone number is required for payment',
            'phone_number.regex' => 'Phone number must be in format 03XXXXXXXXX',
            'cnic_number.required' => 'CNIC number is required',
            'cnic_number.regex' => 'CNIC number must be 13 digits without dashes',
        ];
    }
}
