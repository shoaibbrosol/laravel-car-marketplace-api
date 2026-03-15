<?php

namespace App\Http\Requests\Client\v1\Auction;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Client\v1\Auctions\StoreAuctionPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuctionStoreRequest extends FormRequest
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
            "name" => [
                "required"
            ],
            "email" => [
                "required",
                "email"
            ],
            "phone_number" => [
                "required"
            ],
            "chassis_number" => "required",
            "auction_id" => "required",
            "lot_id" => "required",
            "seller_type" => [
                "nullable",
                Rule::in(['dealer', 'individual'])
            ]
        ];
    }

    public function payload(): StoreAuctionPayload
    {
        return new StoreAuctionPayload(
            name: $this->validated('name'),
            email: $this->validated('email'),
            phone_number: $this->validated('phone_number'),
            chassis_number: $this->validated('chassis_number'),
            auction_id: $this->validated('auction_id'),
            lot_id: $this->validated('lot_id'),
            seller_type: $this->validated('seller_type'),
        );
    }
}
