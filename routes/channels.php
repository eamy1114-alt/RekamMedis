<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('role.{role}', function ($user, string $role) {
    return $user->role === $role;
});

Broadcast::channel('user.{id}', function ($user, int $id) {
    return (int) $user->id === $id;
});
