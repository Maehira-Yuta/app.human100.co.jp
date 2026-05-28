<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('admin.logged_in')) {

            // broadcasting/auth はJSONで403を返す（redirect禁止）
            if ($request->is('broadcasting/auth') || $request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}