<?php

namespace App\Http\Requests\Admin\v1\Payments\Auctions;

use App\Enums\Admin\v1\CommonEnums;
use App\Http\Payloads\Admin\v1\Payments\Auctions\OrderStatusPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderStatusRequest extends FormRequest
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
            "id" => "required",
            "order_id" => "nullable|exists:orders,id",
            "status" => [
                "required",
                Rule::in(CommonEnums::status)    
            ]
        ];
    }

    public function payload(): OrderStatusPayload
    {
        return new OrderStatusPayload(
            id: $this->validated('id'),
            order_id: $this->validated('order_id'),
            status: $this->validated('status')
        );
    }
}
