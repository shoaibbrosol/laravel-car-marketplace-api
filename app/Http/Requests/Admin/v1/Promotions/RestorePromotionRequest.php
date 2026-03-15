<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Promotions;

use Illuminate\Foundation\Http\FormRequest;

class RestorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'promotion_id' => ['nullable', 'exists:promotions,id'],
            'promotion_ids' => ['nullable', 'array'],
            'promotion_ids.*' => ['exists:promotions,id'],
        ];
    }

    public function getPromotionIds(): array
    {
        if ($this->filled('promotion_ids')) {
            return $this->input('promotion_ids');
        }

        return $this->filled('promotion_id') ? [(int) $this->input('promotion_id')] : [];
    }
}
