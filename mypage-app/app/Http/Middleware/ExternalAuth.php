<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\GenericUser;
use Symfony\Component\HttpFoundation\Response;

class ExternalAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('auth.logged_in') || !session('auth.userid')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}