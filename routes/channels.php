<?php

use Illuminate\Support\Facades\Broadcast;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

Broadcast::routes(['middleware' => ['auth:sanctum']]);

Broadcast::channel('chat.room.{roomId}', function ($user, $roomId) {
    // Example: allow if user is authenticated
    return true; 
});


