<?php

namespace App\Http\Requests\Admin\v1\SubscriptionProducts;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\SubscriptionProducts\CreateSubscriptionProductPayload;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'module_id' => ['required', 'exists:modules,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:subscription_products,code'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:subscription_products,slug'],
            'objectable_type' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(['time_based', 'usage_based', 'one_time'])],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'total' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'meta' => ['nullable', 'array'],
            'duration' => ['nullable', 'string', 'max:255'],
            'priority_level' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ];
    }

    public function payload(): CreateSubscriptionProductPayload
    {
        return new CreateSubscriptionProductPayload(
            moduleId: $this->input('module_id'),
            name: $this->input('name'),
            code: $this->input('code'),
            slug: $this->input('slug'),
            objectableType: $this->input('objectable_type'),
            type: $this->input('type'),
            price: $this->input('price'),
            discount: (float) $this->input('discount', 0),
            total: (float) $this->input('total', 0),
            quantity: (int) $this->input('quantity', 1),
            meta: $this->input('meta'),
            duration: $this->input('duration'),
            priorityLevel: $this->input('priority_level', 0),
            isFeatured: $this->input('is_featured', false),
            status: $this->input('status', 'active')
        );
    }
}
