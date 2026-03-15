<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Wishlists;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Wishlists\UpdateWishlistPayload;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
            ],
            'display_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:255',
            ],
            'is_active' => [
                'sometimes',
                'boolean',
            ],
            'is_default' => [
                'sometimes',
                'boolean',
            ],
            'sort_order' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'product_id' => [
                'sometimes',
                'integer',
                'exists:posts,id',
            ],
        ];
    }

    public function payload(): UpdateWishlistPayload
    {
        return new UpdateWishlistPayload(
            name: $this->validated('name'),
            display_name: $this->validated('display_name'),
            description: $this->validated('description'),
            icon: $this->validated('icon'),
            is_active: $this->whenHas('is_active', fn() => (bool) $this->validated('is_active')),
            is_default: $this->whenHas('is_default', fn() => (bool) $this->validated('is_default')),
            sort_order: $this->whenHas('sort_order', fn() => (int) $this->validated('sort_order')),
            product_id: $this->whenHas('product_id', fn() => (int) $this->validated('product_id')),
        );
    }
}
