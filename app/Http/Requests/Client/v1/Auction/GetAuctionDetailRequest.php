<?php

namespace App\Http\Requests\Client\v1\Auction;

use App\Http\Payloads\Client\v1\Auctions\GetAuctionDetailPayload;
use Illuminate\Foundation\Http\FormRequest;

class GetAuctionDetailRequest extends FormRequest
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
            "auction_id" => "required|string",
            "chassis_number" => "required|string",
            "lot_id" => "required|string",
        ];
    }

    public function payload() : GetAuctionDetailPayload {
        return new GetAuctionDetailPayload(
            auction_id: $this->validated('auction_id'),
            chassis_number: $this->validated('chassis_number'),
            lot_id: $this->validated('lot_id'),
        );
    }
}
