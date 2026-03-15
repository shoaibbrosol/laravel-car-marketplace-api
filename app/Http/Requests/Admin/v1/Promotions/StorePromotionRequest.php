<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Promotions;

use App\Http\Payloads\Admin\v1\Promotions\CreatePromotionPayload;
use Illuminate\Foundation\Http\FormRequest;

final class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'descriptions' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'valid_till' => ['required', 'date'],
            'platform' => ['nullable', 'string', 'max:255'],
            'attachment_type' => ['nullable', 'string', 'max:255'],
            'attachment' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function payload(): CreatePromotionPayload
    {
        return new CreatePromotionPayload(
            title: $this->input('title'),
            descriptions: $this->input('descriptions'),
            status: $this->input('status') ?? 'active',
            valid_till: $this->input('valid_till'),
            platform: $this->input('platform'),
            attachment_type: $this->input('attachment_type'),
            attachment: $this->input('attachment')
        );
    }
}
