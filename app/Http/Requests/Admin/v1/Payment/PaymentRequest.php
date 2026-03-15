<?php

namespace App\Http\Requests\Admin\v1\Payment;

use App\Enums\Admin\v1\Payment\PaymentModuleEnum;
use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\PaymentPayload;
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
            'order_id' => 'required',
            'module_type' => [
                'required',
                Rule::in(PaymentModuleEnum::modules)
            ],
            'payment_method' => [
                'required',
                Rule::in(array_keys(PaymentMethods::payment_methods))
            ],
            'phone_number' => 'required_if:payment_method,jazz-cash',
            'cnic_number' => 'required_if:payment_method,jazz-cash',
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
        ];
    }

    public function payload(): PaymentPayload
    {
        return new PaymentPayload(
            order_id: $this->validated('order_id'),
            module_type: $this->validated('module_type'),
            payment_method: $this->validated('payment_method'),
            phone_number: $this->validated('phone_number'),
            cnic_number: $this->validated('cnic_number'),
            transaction_number: $this->validated('transaction_number'),
            files: $this->validated('files'),
        );
    }
}
