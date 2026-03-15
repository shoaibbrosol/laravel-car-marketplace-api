<?php

namespace App\Http\Resources\Client\v1\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->notification_type,
            'title' => $this->notification_title,
            'message' => $this->notification_msg,
            'data' => $this->additional_parameters,
            'image' => $this->image,
            'click_action' => $this->click_action_url,
            'is_read' => (bool) $this->is_read,
            'is_sent' => (bool) $this->is_sent,
            'read_at' => $this->read_at?->toISOString(),
            'sent_at' => $this->sent_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'notifiable' => $this->when($this->notifiable, [
                'id' => $this->notifiable?->id,
                'type' => $this->notifiable_type,
            ]),
        ];
    }
}
