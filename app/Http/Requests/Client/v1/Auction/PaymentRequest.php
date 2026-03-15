<?php

namespace App\Http\Requests\Client\v1\Auction;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Client\v1\Auctions\AuctionPaymentPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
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
            "auction_id" => "required",
            "order_id" => "required",
            "payment_method" => [
                "required_if:is_quota,null",
                "nullable",
                Rule::in(array_merge(array_keys(PaymentMethods::payment_methods), ['quota'])),
            ],
            "transaction_number" => [
                "required_if:payment_method,dbt",
                "nullable",
                "string"
            ],
            "files"   => [
                "required_if:payment_method,dbt",
                "array",
                "max:2"
            ],
            "files.*" => [
                "file",
                "mimes:jpg,jpeg,png,pdf,webp",
                "max:2048",
            ],
            "is_quota" => "nullable|boolean",
            "cnic" => "required_if:payment_method,jazz-cash"
        ];
    }

    public function payload(): AuctionPaymentPayload
    {
        return new AuctionPaymentPayload(
            auction_id: $this->validated('auction_id'),
            order_id: $this->validated('order_id'),
            payment_method: $this->validated('payment_method'),
            is_quota: $this->validated('is_quota'),
            transaction_number: $this->validated('transaction_number'),
            files: $this->validated('files'),
            cnic: $this->validated('cnic'),
        );
    }
}
