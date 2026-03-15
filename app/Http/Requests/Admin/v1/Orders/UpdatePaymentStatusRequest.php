<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Orders;

use App\Enums\Admin\v1\PaymentMethods;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdatePaymentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'status' => ['required_without:payment_status', 'string', Rule::in(array_values(PaymentMethods::payment_status))],
            'payment_status' => ['required_without:status', 'string', Rule::in(['unpaid', 'paid', 'failed', 'cancelled', 'pending', 'processing', 'withdrawal', 'completed'])],
        ];
    }
}
