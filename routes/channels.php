<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::routes(['middleware' => ['auth:api']]);
Broadcast::channel('rt.{id}', function ($user, $id) {
    return (int) $user->rt_id === (int) $id;
});

Broadcast::channel('public-channel', function () {
    return true; // Anyone can listen to this channel
});
