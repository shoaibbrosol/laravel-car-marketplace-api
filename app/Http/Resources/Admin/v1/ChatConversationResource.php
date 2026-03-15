<?php

namespace App\Http\Resources\Admin\v1;

use App\Http\Resources\Client\v1\UsedCars\PostResource;
use App\Http\Resources\Client\v1\Users\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $participantTwoId = auth()->user()->id == $this->participantOne->id ? optional($this->participantTwo)->id : optional($this->participantOne)->id;

        $lastMessageTime = $this->whenLoaded('messages', function () use ($participantTwoId) {
            $lastMessage = $this->messages
                ->where('sender_id', $participantTwoId)
                ->sortByDesc('created_at')
                ->first();

            return $lastMessage
                ? Carbon::parse($lastMessage->created_at)->diffForHumans()
                : null;
        });

        return [
            'id' => $this->id,
            'post' => new PostResource($this->whenLoaded('post')),
            'user' => auth()->user()->id == $this->participantOne->id ? new UserResource($this->whenLoaded('participantTwo')) : new UserResource($this->whenLoaded('participantOne')),
            'last_seen' => $lastMessageTime,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}