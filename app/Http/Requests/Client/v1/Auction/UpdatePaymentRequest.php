<?php

namespace App\Http\Requests\Client\v1\Auction;

use App\Http\Payloads\Client\v1\Auctions\UpdatePaymentPayload;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentRequest extends FormRequest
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
            "auction_id" => "required|exists:auction_sheet_details,uuid",
        ];
    }

    public function payload(): UpdatePaymentPayload
    {
        return new UpdatePaymentPayload(
            auction_id: $this->validated('auction_id'),
        );
    }
}
