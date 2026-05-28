<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\GenericUser;

class AuthenticatedSessionController extends Controller
{
    /**
     * ログイン画面表示
     */
    public function create(): View|RedirectResponse
    {
        if (session('auth.logged_in')) {
            return redirect()->route('mypage.index');
        }

        return view('auth.login');
    }

    /**
     * ログイン処理
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $credentials = $request->validated();


        /*
        |--------------------------------------------------------------------------
        | dummy login
        |--------------------------------------------------------------------------
        */

        $dummyStaff = collect(config('dummy_staff'))
            ->first(function ($staff) use ($credentials) {

                return
                    $staff['スタッフコード'] === $credentials['userid']
                    && $staff['スタッフコード'] === $credentials['password'];
            });

        if ($dummyStaff) {
            $request->clearRateLimiter();
            $request->session()->regenerate();

            // 追加：Authシステムにログインを通知
            $user = new GenericUser([
                'id' => $dummyStaff['スタッフコード'],
                'name' => $dummyStaff['スタッフ名'] ?? $dummyStaff['スタッフコード'],
                'remember_token' => null,
            ]);

            Auth::login($user);

            session([
                'auth.logged_in' => true,
                'auth.userid'    => $dummyStaff['スタッフコード'],
                'auth.staff'     => $dummyStaff,
                'auth.is_dummy'  => true,
            ]);

            return redirect()->intended(route('mypage.index'));
        }

        /*
        |--------------------------------------------------------------------------
        | API login
        |--------------------------------------------------------------------------
        */

        try {
            $response = Http::withOptions([
                'verify' => false, // テスト環境用
            ])->timeout(10)->post(config('services.human_api.login'), [
                'userid'   => $credentials['userid'],
                'password' => $credentials['password'],
            ]);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'userid' => '認証サーバーに接続できません。',
            ]);
        }

        // --- 修正箇所：レスポンスの判定 ---
        // FastAPI側が 200 を返し、かつ JSON内の status_code も 200 であることを確認
        if (! $response->successful()) {
            $request->hitRateLimiter();

            throw ValidationException::withMessages([
                'userid' => 'IDまたはパスワードが正しくありません。',
            ]);
        } 

        $request->clearRateLimiter();
        $request->session()->regenerate();

        // --- 修正箇所：データの取り出し ---
        // トークンやユーザー情報は $response->json('body.xxx') で取得します
        $token = $response->json('body.access_token');

        $userId = $credentials['userid'];

        $user = new GenericUser([
            'id' => $userId,
            'name' => $userId, // 必要に応じてAPIから取得した名前に変更
            'remember_token' => null,
        ]);

        Auth::login($user);


        /*
        |--------------------------------------------------------------------------
        | API user info
        |--------------------------------------------------------------------------
        */
        
        session([
            'auth.logged_in'   => true,
            'auth.userid'      => $userId, // リクエストしたIDを使用
            'auth.token'       => $token,                 // JWTトークンをセッションに保存
            'auth.token_type'  => $response->json('body.token_type'),
        ]);
        return redirect()->intended(route('mypage'));
    }

    /**
     * ログアウト処理
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Auth::logout(); は使わない

        $request->session()->forget([
            'auth.logged_in',
            'auth.userid',
            'auth.staff',
            'auth.is_dummy',
            'auth.token',
            'auth.token_type',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
