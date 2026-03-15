<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Promotions;

use App\Http\Payloads\Admin\v1\Promotions\UpdatePromotionPayload;
use Illuminate\Foundation\Http\FormRequest;

final class UpdatePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'descriptions' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
            'valid_till' => ['sometimes', 'nullable', 'date'],
            'platform' => ['sometimes', 'nullable', 'string', 'max:255'],
            'attachment_type' => ['sometimes', 'nullable', 'string', 'max:255'],
            'attachment' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    public function payload(): UpdatePromotionPayload
    {
        return new UpdatePromotionPayload(
            id: (int) $this->route('promotion')->id,
            title: $this->input('title'),
            descriptions: $this->input('descriptions'),
            status: $this->input('status'),
            valid_till: $this->input('valid_till'),
            platform: $this->input('platform'),
            attachment_type: $this->input('attachment_type'),
            attachment: $this->input('attachment'),
        );
    }
}
