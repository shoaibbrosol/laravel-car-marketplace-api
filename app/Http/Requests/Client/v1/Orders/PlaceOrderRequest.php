<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Orders;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['product', 'plan'])],
            'payment_method' => ['required', Rule::in(['dbt', 'jazz-cash', 'mcb', 'free'])],
            'transaction_number' => ['required_if:payment_method,dbt', 'string'],
            'images' => ['required_if:payment_method,dbt', 'array', 'min:1'],
            'images.*' => ['file', 'image', 'max:5120'],
            'phone_number' => ['required_if:payment_method,jazz-cash', 'string'],
            'cnic_number' => ['required_if:payment_method,jazz-cash', 'string'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['nullable', Rule::requiredIf(fn() => 'product' === $this->input('type')), 'array', 'min:1'],
            'items.*.item_slug' => ['required_with:items', 'string'],
            'items.*.objectable_id' => ['required_with:items', 'integer', 'min:1'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'plan_id' => ['required_if:type,plan', 'integer', 'exists:subscription_plans,id'],
        ];
    }
}
