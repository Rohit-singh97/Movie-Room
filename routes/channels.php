<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('room.{slug}', function ($user, $slug) {
    return true;
});

Broadcast::channel('room.{slug}.host', function ($user, $slug) {
    return true;
});
