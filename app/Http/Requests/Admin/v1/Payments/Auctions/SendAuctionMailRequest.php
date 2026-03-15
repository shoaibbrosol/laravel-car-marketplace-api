<?php

namespace App\Http\Requests\Admin\v1\Payments\Auctions;

use App\Actions\Admin\v1\Payments\Auctions\SendAuctionMailAction;
use App\Enums\Admin\v1\CommonEnums;
use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\Auctions\AuctionMailPayload;
use App\Http\Payloads\Admin\v1\Payments\Auctions\OrderStatusPayload;
use App\Http\Payloads\Admin\v1\Payments\Auctions\PaymentStatusPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendAuctionMailRequest extends FormRequest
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
            "id" => "required|exists:auction_sheet_details,id"
        ];
    }

    public function payload(): AuctionMailPayload
    {
        return new AuctionMailPayload(
            id: $this->validated('id')
        );
    }
}
