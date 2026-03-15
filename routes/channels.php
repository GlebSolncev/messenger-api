<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('messenger.user.{id}', static function ($user, $id) {
    return (int) $user->id === (int) $id;
});
