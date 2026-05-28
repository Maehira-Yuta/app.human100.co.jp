<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.room.{roomId}', function ($user, $roomId) {
    // スタッフ側(auth) または 管理者側(admin) のどちらかがログイン済みなら許可
    return session('auth.logged_in') === true || session('admin.logged_in') === true;
});