<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Conversation extends Model
{
    protected $table = 'conversations';
    protected $primaryKey = 'id';

    protected $fillable = [
        'participant_one_id',
        'participant_two_id',
        'last_message_at',
        'conversationable_id',
        'conversationable_type',
        'encrypted_id'
    ];

    protected $casts = [
        'last_message_at' => 'datetime'
    ];

    public function post() {
        return $this->belongsTo(Post::class, 'conversationable_id');
    }

    public function participantOne()
    {
        return $this->belongsTo(User::class, 'participant_one_id');
    }

    public function participantTwo()
    {
        return $this->belongsTo(User::class, 'participant_two_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }
    public function conversationable()
    {
        return $this->morphTo();
    }

    public function otherUser(User $user): User
    {
        return $user->id === $this->participant_one_id ? $this->participantTwo : $this->participantOne;
    }

    public function participants(): array
    {
        return [$this->participantOne, $this->participantTwo];
    }

    // Scope to fetch conversation between two users for a specific context
    public function scopeBetweenUsers($query, $participantOneId, $participantTwoId, $conversationableId, $conversationableType)
    {
        return $query->where(function ($q) use ($participantOneId, $participantTwoId, $conversationableId, $conversationableType) {
            $q->where('participant_one_id', $participantOneId)
            ->where('participant_two_id', $participantTwoId)
            ->where('conversationable_id', $conversationableId)
            ->where('conversationable_type', $conversationableType);
        })->orWhere(function ($q) use ($participantOneId, $participantTwoId, $conversationableId, $conversationableType) {
            $q->where('participant_one_id', $participantTwoId)
            ->where('participant_two_id', $participantOneId)
            ->where('conversationable_id', $conversationableId)
            ->where('conversationable_type', $conversationableType);
        });
    }
}
