<?php

namespace App\Http\Requests\Admin\v1\SubscriptionProducts;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\SubscriptionProducts\UpdateSubscriptionProductPayload;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'module_id' => ['sometimes', 'exists:modules,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:255', Rule::unique('subscription_products', 'code')->ignore($this->route('subscriptionProduct'))],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', Rule::unique('subscription_products', 'slug')->ignore($this->route('subscriptionProduct'))],
            'objectable_type' => ['sometimes', 'nullable', 'string', 'max:255'],
            'type' => ['sometimes', Rule::in(['time_based', 'usage_based', 'one_time'])],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'discount' => ['sometimes', 'numeric', 'min:0'],
            'total' => ['sometimes', 'numeric', 'min:0'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'meta' => ['sometimes', 'nullable', 'array'],
            'duration' => ['sometimes', 'string', 'max:255'],
            'priority_level' => ['sometimes', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }

    public function payload(): UpdateSubscriptionProductPayload
    {
        $data = [];

        foreach (['module_id', 'name', 'code', 'slug', 'objectable_type', 'type', 'price', 'discount', 'total', 'quantity', 'meta', 'duration', 'priority_level', 'is_featured', 'status'] as $key) {
            if ($this->has($key)) {
                $data[$key] = $this->input($key);
            }
        }

        return new UpdateSubscriptionProductPayload(data: $data);
    }
}
