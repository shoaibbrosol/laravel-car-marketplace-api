<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Modules;

use App\Http\Payloads\Admin\v1\Modules\CreateModulePayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:modules,code'],
            'category' => ['required', Rule::in(['product', 'service'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'subscription_product_ids' => ['nullable', 'array'],
            'subscription_product_ids.*' => ['integer', 'distinct', 'exists:subscription_products,id'],
        ];
    }

    public function payload(): CreateModulePayload
    {
        return new CreateModulePayload(
            name: $this->input('name'),
            code: $this->input('code'),
            category: $this->input('category'),
            subscriptionProductIds: $this->input('subscription_product_ids', []),
            status: $this->input('status', 'active'),
        );
    }
}
