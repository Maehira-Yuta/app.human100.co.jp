<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\GenericUser;
use Symfony\Component\HttpFoundation\Response;

class RestoreUserFromSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // ミドルウェア内であればセッションが読み取れます
        if ($request->session()->has('auth.userid')) {
            $user = new GenericUser([
                'id' => $request->session()->get('auth.userid'),
                'name' => $request->session()->get('auth.userid'),
            ]);

            // Authシステムにユーザーをセット
            Auth::setUser($user);
        }

        elseif ($request->session()->has('admin.user_code')) {
            $user = new GenericUser([
                'id'   => $request->session()->get('admin.user_code'),
                'name' => $request->session()->get('admin.user_code'),
            ]);

            Auth::setUser($user);
        }

        return $next($request);
    }
}