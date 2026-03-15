<?php

namespace App\Http\Requests\Admin\v1\Payments\Auctions;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\Auctions\PaymentStatusPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentStatusRequest extends FormRequest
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
            "payment_id" => "required|exists:payments,id",
            "id" => "required",
            "status" => [
                "required",
                Rule::in(array_values(PaymentMethods::payment_status)),  
            ]
        ];
    }

    public function payload(): PaymentStatusPayload
    {
        return new PaymentStatusPayload(
            payment_id: $this->validated('payment_id'),
            id: $this->validated('id'),
            status: $this->validated('status')
        );
    }
}
