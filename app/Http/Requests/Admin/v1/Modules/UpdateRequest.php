<?php

namespace App\Http\Requests\Admin\v1\Modules;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Modules\UpdateModulePayload;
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
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:255', Rule::unique('modules', 'code')->ignore($this->route('module')->id)],
            'category' => ['sometimes', Rule::in(['product', 'service'])],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
            'subscription_product_ids' => ['sometimes', 'array'],
            'subscription_product_ids.*' => ['integer', 'distinct', 'exists:subscription_products,id'],
        ];
    }

    public function payload(): UpdateModulePayload
    {
        $subscriptionProductIds = null;
        if ($this->has('subscription_product_ids')) {
            $subscriptionProductIds = $this->input('subscription_product_ids', []);
        }

        return new UpdateModulePayload(
            name: $this->input('name'),
            code: $this->input('code'),
            category: $this->input('category'),
            subscriptionProductIds: $subscriptionProductIds,
            status: $this->input('status')
        );
    }
}
