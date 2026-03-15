<?php

namespace App\Http\Requests\Admin\v1\Payment;

use App\Enums\Admin\v1\Payment\PaymentModuleEnum;
use App\Http\Payloads\Admin\v1\Payments\GetOrderDetailsPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetOrderDetailsRequest extends FormRequest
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
            'order_id' => 'required',
            'module_type' => [
                'required',
                Rule::in(PaymentModuleEnum::modules)
            ]
        ];
    }

    public function payload(): GetOrderDetailsPayload  {
        return new GetOrderDetailsPayload(
            order_id: $this->validated('order_id'),
            module_type: $this->validated('module_type'),
        );
    }
}
