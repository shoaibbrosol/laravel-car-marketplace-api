<?php

namespace App\Http\Requests\Admin\v1\Quota;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Quota\CreateQuotaPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
            "user_id" => "required|integer|exists:users,id",
            "quota" => "required|min:1",
            "payment_method" => [
                "required",
                Rule::in(array_keys(PaymentMethods::payment_methods))
            ],
            "transaction_number" => "required",
            "validity" => "string|nullable",
            'files'   => ['required_if:payment_method,dbt', 'array', 'max:2'],
            "files.*" => [
                "file",         
                "mimes:jpg,jpeg,png,pdf,webp",
                "max:2048",
            ],
        ];
    }


    /**
     * Convert validated request into payload
     */
    public function payload(): CreateQuotaPayload
    {
        return new CreateQuotaPayload(
            user_id: (int) $this->validated('user_id'),
            quota: (int) $this->validated('quota'),
            payment_method: $this->validated('payment_method'),
            transaction_number: $this->validated('transaction_number'),
            validity: $this->validated('validity'),
            files: $this->validated('files', []),
        );
    }
}
