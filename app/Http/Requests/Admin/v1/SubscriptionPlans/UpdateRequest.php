<?php

namespace App\Http\Requests\Admin\v1\SubscriptionPlans;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\SubscriptionPlans\UpdateSubscriptionPlanPayload;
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
            'code' => ['sometimes', 'string', 'max:255', Rule::unique('subscription_plans', 'code')->ignore($this->route('subscriptionPlan'))],
            'tag_line' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'billing_cycle_days' => ['sometimes', 'integer', 'min:1'],
            'number_of_cycle' => ['sometimes', 'integer', 'min:1'],
            'price_per_cycle' => ['sometimes', 'numeric', 'min:0'],
            'auto_refund' => ['sometimes', 'boolean'],
            'discount' => ['sometimes', 'numeric', 'min:0'],
            'entitlements' => ['sometimes', 'array'],
            'entitlements.*.product_id' => ['required', 'exists:subscription_products,id'],
            'entitlements.*.monthly_unit' => ['required', 'integer', 'min:0'],
            'entitlements.*.validity_date' => ['nullable', 'date'],
            'entitlements.*.rebate_allowed' => ['nullable', 'boolean'],
            'entitlements.*.priority_level' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function payload(): UpdateSubscriptionPlanPayload
    {
        return new UpdateSubscriptionPlanPayload(
            name: $this->input('name'),
            code: $this->input('code'),
            tagLine: $this->input('tag_line'),
            description: $this->input('description'),
            billingCycleDays: $this->filled('billing_cycle_days') ? (int) $this->input('billing_cycle_days') : null,
            numberOfCycle: $this->filled('number_of_cycle') ? (int) $this->input('number_of_cycle') : null,
            pricePerCycle: $this->input('price_per_cycle'),
            autoRefund: $this->input('auto_refund'),
            discount: $this->input('discount'),
            entitlements: $this->input('entitlements')
        );
    }
}
