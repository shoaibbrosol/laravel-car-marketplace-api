<?php

namespace App\Http\Requests\Admin\v1\Subscriptions;

use App\Http\Payloads\Admin\v1\Subscriptions\UpdateSubscriptionPayload;
use App\Models\Subscription;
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
            'user_id' => [
                'required',
                'exists:users,id'
            ],
            'plan_id' => [
                'required',
                'exists:subscription_plans,id'
            ],
            'start_date' => 'required',
            'end_date' => 'required',
            'status' => [
                'required',
            ],
            'auto_renewal' => ['nullable', 'boolean']
        ];
    }

    public function payload(): UpdateSubscriptionPayload
    {
        return new UpdateSubscriptionPayload(
            user_id: $this->input('user_id'),
            plan_id: $this->input('plan_id'),
            start_date: $this->input('start_date'),
            end_date: $this->input('end_date'),
            status: $this->input('status'),
            auto_renewal: $this->input('auto_renewal'),
        );
    }
}
