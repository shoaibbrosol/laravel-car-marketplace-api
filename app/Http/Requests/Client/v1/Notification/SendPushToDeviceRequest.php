<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\SendPushToDevicePayload;
use Illuminate\Foundation\Http\FormRequest;

class SendPushToDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'   => ['required', 'integer'],
            'title'     => ['required', 'string', 'max:255'],
            'body'      => ['required', 'string', 'max:1000'],
            'data'      => ['nullable', 'array'],
            'platform'  => ['nullable', 'string', 'in:ios,android,web'],
            'is_silent' => ['nullable', 'boolean'],
            // notifiable fields are optional now because we set defaults
            'notifiable_id'   => ['nullable', 'integer'],
            'notifiable_type' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'User ID is required.',
            'title.required'   => 'Title is required.',
            'body.required'    => 'Body is required.',
            'platform.in'      => 'Platform must be one of ios, android, or web.',
        ];
    }

    /**
     * Convert validated request into payload
     */
    public function payload(): SendPushToDevicePayload
    {
        return new SendPushToDevicePayload(
            user_id: (int) $this->validated('user_id'),
            title: $this->validated('title'),
            body: $this->validated('body'),
            notifiable_id: (int) ($this->validated('notifiable_id') ?? $this->validated('user_id')),
            notifiable_type: $this->validated('notifiable_type') ?? 'App\Models\User',
            data: $this->validated('data') ?? [],
            platform: $this->validated('platform') ?? null,
            is_silent: $this->validated('is_silent') ?? false,
        );
    }
}
