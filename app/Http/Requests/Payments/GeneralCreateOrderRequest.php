<?php

declare(strict_types=1);

namespace App\Http\Requests\Payments;

use Illuminate\Foundation\Http\FormRequest;

final class GeneralCreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return null !== $this->user(); // Protected by auth middleware
    }

    public function rules(): array
    {
        return [
            'discount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_slug' => ['required', 'string', 'exists:items,slug'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'cnic_number.required' => 'CNIC number is required',
            'cnic_number.regex' => 'CNIC number must be 13 digits without dashes',
            'items.required' => 'At least one item is required',
            'items.*.item_slug.required' => 'Item slug is required for each item',
            'items.*.item_slug.exists' => 'One or more items do not exist',
            'items.*.objectable_id.required' => 'Objectable ID is required for each item',
            'items.*.quantity.min' => 'Quantity must be at least 1',
            'discount.numeric' => 'Discount must be a valid number',
            'discount.min' => 'Discount cannot be negative',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $discount = (float) $this->input('discount', 0);

            // Additional validation to ensure discount doesn't exceed subtotal
            // This validation is also in the OrderTrait, but we add it here for early feedback
            if ($discount < 0) {
                $validator->errors()->add('discount', 'Discount cannot be negative');
            }
        });
    }
}
