<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {

            // ルート名で管理画面判定（これが一番安全）
            if ($request->routeIs('admin.*')) {
                return route('admin.login');
            }

            // フロント側
            return route('login');
        }

        return null;
    }
}
