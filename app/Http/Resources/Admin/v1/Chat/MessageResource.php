<?php

namespace App\Http\Resources\Admin\v1\Chat;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $messages = [];
        foreach ($this->resource as $key => $collection) {
            $messages['data'][$key]['message'] = $collection->message;
            $messages['data'][$key]['sender_id'] = $collection->sender_id;
            $messages['data'][$key]['receiver_id'] = $collection->sender_id == $collection->conversation->participantOne->id ? $collection->conversation->participantTwo->id : $collection->conversation->participantOne->id;
            $messages['data'][$key]['is_read'] = $collection->is_read;
            $messages['data'][$key]['created_at'] = $collection->created_at;
            $messages['data'][$key]['sent'] = auth()->user()->id == $collection->sender_id;
            $messages['data'][$key]['sender_name'] = $collection->conversation->participantOne->id == $collection->sender_id ? $collection->conversation->participantOne->name : $collection->conversation->participantTwo->name;
            $messages['data'][$key]['sender_image'] = $collection->conversation->participantOne->id == $collection->sender_id ? $collection->conversation->participantOne->medias->first()?->path : $collection->conversation->participantTwo->medias->first()?->path;  
            $messages['data'][$key]['is_attachment'] = $collection->is_attachment;
            $messages['data'][$key]['attachments'] = $this->makeAttachments($collection->medias);
        }

        return $messages;
    }

    private function makeAttachments($medias) {
        $links = [];
        foreach ($medias as $key => $value) {
            $links[] = $value->path;
        }

        return $links;
    }
}
