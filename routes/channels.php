<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});


// Private channel (single user)
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// // Presence channel (multiple users)
// Broadcast::channel('chat.{roomId}', function ($user, $roomId) {
//     return ['id' => $user->id, 'name' => $user->name];
// });

Broadcast::channel('private-chat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
// Public channel (no auth required)
Broadcast::channel('public-channel', function () {
    return true;
});

// Presence Chat Channel
Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    return [
        'id' => $user->id,
        'name' => $user->name,
    ];
});


Broadcast::channel('online-status', function ($user) {
    return [
        'id' => $user->id,
        'name' => $user->name,
    ];
});