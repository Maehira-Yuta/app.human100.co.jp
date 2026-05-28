<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. IP制限 (127.0.0.1 または IPv6の回送アドレス)
        if (!in_array($request->ip(), ['127.0.0.1', '::1'])) {
            abort(403, 'Unauthorized IP Address.');
        }

        // 2. トークンチェック (ヘッダーに 'X-Internal-Token' があるか)
        $token = $request->header('X-Internal-Token');
        $secret = config('app.internal_token'); // .env で設定

        if (!$token || $token !== $secret) {
            abort(401, 'invalid.');
        }

        return $next($request);
    }
}
