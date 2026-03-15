<?php

namespace App\Http\Requests\Client\v1\Subscriptions;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Client\v1\Subscriptions\PurchaseSubscriptionPayload;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'exists:subscription_plans,id'],
            'number_of_cycle' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function payload(): PurchaseSubscriptionPayload
    {
        return new PurchaseSubscriptionPayload(
            planId: (int) $this->input('plan_id'),
            numberOfCycle: $this->filled('number_of_cycle') ? (int) $this->input('number_of_cycle') : null
        );
    }
}
