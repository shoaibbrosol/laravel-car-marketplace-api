<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Wishlists;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Wishlists\CreateWishlistPayload;

final class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'nullable',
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
                'boolean',
            ],
            'is_default' => [
                'boolean',
            ],
            'sort_order' => [
                'integer',
                'min:0',
            ],
            'post_id' => [
                'required',
                'integer',
                'exists:posts,id',
            ],
        ];
    }

    public function payload(): CreateWishlistPayload
    {
        return new CreateWishlistPayload(
            name: $this->validated('name'),
            display_name: $this->validated('display_name'),
            description: $this->validated('description'),
            icon: $this->validated('icon'),
            is_active: (bool) $this->validated('is_active', true),
            is_default: (bool) $this->validated('is_default', false),
            sort_order: (int) $this->validated('sort_order', 0),
            post_id: (int) $this->validated('post_id'),
            user_id: auth()->user()->id ?? (int) $this->validated('user_id'),
        );
    }
}
