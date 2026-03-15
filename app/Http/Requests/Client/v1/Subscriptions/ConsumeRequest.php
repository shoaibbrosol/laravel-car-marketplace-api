<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Subscriptions;

use App\Http\Payloads\Client\v1\Subscriptions\ConsumeSubscriptionEntitlementPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ConsumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_slug' => ['required', 'string', 'exists:subscription_products,slug'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'objectable_id' => [
                Rule::requiredIf(fn() => in_array($this->input('product_slug'), ['auction', 'normal_ads', 'feature_ads'], true)),
                'integer',
                'min:1',
                Rule::when(
                    'auction' === $this->input('product_slug'),
                    Rule::exists('auction_sheet_details', 'id')->where(fn($q) => $q->where('user_id', (int) auth()->id())),
                    Rule::exists('posts', 'id')->where(fn($q) => $q->where('user_id', (int) auth()->id())),
                ),
            ],
        ];
    }

    public function payload(): ConsumeSubscriptionEntitlementPayload
    {
        return new ConsumeSubscriptionEntitlementPayload(
            productSlug: $this->input('product_slug'),
            quantity: (int) $this->input('quantity', 1),
            objectableId: $this->filled('objectable_id') ? (int) $this->input('objectable_id') : null,
        );
    }
}
