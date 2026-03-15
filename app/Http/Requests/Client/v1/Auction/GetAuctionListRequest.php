<?php

namespace App\Http\Requests\Client\v1\Auction;

use App\Http\Payloads\Client\v1\Auctions\GetChassisListPayload;
use Illuminate\Foundation\Http\FormRequest;

class GetAuctionListRequest extends FormRequest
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
            "chassis_number" => [
                "required",
                "string",
                /* "in:Test" */
                /* "regex:/^[A-Z0-9]+-[0-9]+$/", */
            ] // with chassis number format   
        ];
    }

    public function payload(): GetChassisListPayload
    {
        return new GetChassisListPayload(
            chassis_number: $this->validated('chassis_number')
        );
    }
}
