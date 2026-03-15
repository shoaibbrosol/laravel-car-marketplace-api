<?php

namespace App\Http\Requests\Admin\v1\SubscriptionPlans;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\SubscriptionPlans\CreateSubscriptionPlanPayload;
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
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:subscription_plans,code'],
            'tag_line' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'billing_cycle_days' => ['required', 'integer', 'min:1'],
            'number_of_cycle' => ['nullable', 'integer', 'min:1'],
            'price_per_cycle' => ['required', 'numeric', 'min:0'],
            'auto_refund' => ['nullable', 'boolean'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'entitlements' => ['nullable', 'array'],
            'entitlements.*.product_id' => ['required', 'exists:subscription_products,id'],
            'entitlements.*.monthly_unit' => ['required', 'integer', 'min:0'],
            'entitlements.*.validity_date' => ['nullable', 'date'],
            'entitlements.*.rebate_allowed' => ['nullable', 'boolean'],
            'entitlements.*.priority_level' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function payload(): CreateSubscriptionPlanPayload
    {
        return new CreateSubscriptionPlanPayload(
            name: $this->input('name'),
            code: $this->input('code'),
            tagLine: $this->input('tag_line'),
            description: $this->input('description'),
            billingCycleDays: (int) $this->input('billing_cycle_days'),
            numberOfCycle: (int) $this->input('number_of_cycle', 1),
            pricePerCycle: $this->input('price_per_cycle'),
            autoRefund: $this->input('auto_refund', false),
            discount: $this->input('discount', 0),
            entitlements: $this->input('entitlements', [])
        );
    }
}
