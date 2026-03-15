<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Notification;

use App\Http\Payloads\Client\v1\Notification\SoftDeleteNotificationPayload;
use Illuminate\Foundation\Http\FormRequest;

final class SoftDeleteNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'notification_ids' => ['required', 'array', 'min:1'],
            'notification_ids.*' => ['integer', 'exists:notifications,id'],
        ];
    }

    public function payload(): SoftDeleteNotificationPayload
    {
        return new SoftDeleteNotificationPayload(
            notification_ids: $this->input('notification_ids', [])
        );
    }
}
