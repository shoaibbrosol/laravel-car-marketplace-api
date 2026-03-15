<?php

namespace App\Http\Resources\Admin\v1\Chat;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Carbon;

class ChatCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        $chats = [];

        foreach ($this->collection as $key => $collection) {
            $image = '';
            if (auth()->user()->id == $collection->participantOne->id) {
                $medias = $collection->participantTwo->medias;
                if ($medias->count() && !empty($medias)) {
                        $image = $medias->first()->path;
                    }
            } else {
                $medias = $collection->participantOne->medias;
                if ($medias->count() && !empty($medias)) {
                    $image = $medias->first()->path;
                }
            }

            $chats[$key] = [
                'id' => $collection->id,
                'encrypted_id' => $collection->encrypted_id,
                'message' => $collection->messages->count() ? $collection->messages->first()->message : '',
                'created_at' => $collection->messages->count()
                    ? Carbon::parse($collection->messages->first()->created_at)->diffForHumans()
                    : null,
                'sender_id' => auth()->user()->id == $collection->participantOne->id ? $collection->participantTwo->id : auth()->user()->id,
                'sender_name' => auth()->user()->id == $collection->participantOne->id ? $collection->participantTwo->name : auth()->user()->name,
                'receiver_id' => auth()->user()->id == $collection->participantOne->id ? $collection->participantTwo->id : auth()->user()->id,
                'is_read' => $collection->messages->count() ? $collection->messages->first()->is_read : 0,
                'receiver_name' => auth()->user()->id != $collection->participantTwo->id ? $collection->participantTwo->name : $collection->participantOne->name,
                'image' => $image
            ];
        }

        return [
            'chats' => $chats
        ];
    }
}
