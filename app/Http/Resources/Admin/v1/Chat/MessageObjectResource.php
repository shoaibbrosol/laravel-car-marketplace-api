<?php

namespace App\Http\Resources\Admin\v1\Chat;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageObjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $conversation = $this->conversation;
        // dd($conversation);

        $isSenderParticipantOne = $conversation?->participantOne?->id === $this->sender_id;

        $sender = $isSenderParticipantOne
            ? $conversation?->participantOne
            : $conversation?->participantTwo;

        return [
            'id'            => $this->id,
            'message'       => $this->message,
            'sender_id'     => $this->sender_id,
            'receiver_id'   => auth()->id() === $conversation->participantOne->id ? $conversation->participantTwo->id : $conversation->participantOne->id,
            'is_read'       => $this->is_read,
            'created_at'    => $this->created_at,
            'sent'          => auth()->id() === $this->sender_id,
            'is_attachment' => (bool) $this->is_attachment,
            'conversation_id' => $this->conversation_id,

            'sender_name'   => $sender?->name,
            'sender_image'  => $sender?->medias?->first()?->path,

            'attachments'   => $this->formatAttachments(),
        ];
    }

    protected function formatAttachments(): array
    {
        if (!$this->relationLoaded('medias')) {
            return [];
        }

        return $this->medias->map(function ($media) {
            return [
                'id'        => $media->id,
                'path'      => $media->path,
                'mime_type' => $media->mime_type,
                'size'      => $media->size,
                'url'       => asset('storage/' . $media->path),
            ];
        })->toArray();
    }
}
