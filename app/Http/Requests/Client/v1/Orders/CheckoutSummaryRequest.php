<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Orders;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CheckoutSummaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'integer', 'exists:subscription_plans,id'],
            'payment_method' => ['sometimes', 'string', Rule::in(['dbt', 'jazz-cash', 'mcb'])],
            'discount' => ['sometimes', 'numeric', 'min:0'],
        ];
    }
}
