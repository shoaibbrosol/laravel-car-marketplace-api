<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Promotions;

use Illuminate\Foundation\Http\FormRequest;

final class PatchActivePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'promotion_id' => ['nullable', 'integer', 'exists:promotions,id'],
            'promotion_ids' => ['nullable', 'array'],
            'promotion_ids.*' => ['exists:promotions,id'],
            'action' => ['required', 'in:active,inactive'],
        ];
    }

    public function getAction(): bool
    {
        return $this->input('action') === 'active';
    }

    public function getPromotionIds(): array
    {
        if ($this->filled('promotion_ids')) {
            return $this->input('promotion_ids');
        }

        return $this->filled('promotion_id') ? [(int) $this->input('promotion_id')] : [];
    }
}
