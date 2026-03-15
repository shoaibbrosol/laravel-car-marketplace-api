<?php

declare(strict_types=1);

namespace App\Http\Requests\Mobile\v1\Notification;

use App\Http\Payloads\Mobile\v1\Notification\MarkNotificationsAsUnReadPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class MarkNotificationsAsUnReadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'type' => ['nullable', 'string', 'max:255'],
            'mark_older_than' => ['nullable', 'integer', 'min:1'],
            'notification_ids' => ['nullable', 'array'],
            'notification_ids.*' => ['integer', 'exists:notifications,id'], 
        ];
    }

    public function payload(?int $notificationId = null): MarkNotificationsAsUnReadPayload
    {
        return new MarkNotificationsAsUnReadPayload(
            user_id: Auth::id(),
            notification_ids: $this->input('notification_ids', [$notificationId]),
            type: $this->validated('type'),
            mark_older_than: $this->validated('mark_older_than'),
        );
    }
}