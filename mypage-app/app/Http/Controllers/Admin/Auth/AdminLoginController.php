<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    public function create()
    {
        if (session('admin.logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

       /**
        * ============================================
        * 開発用ダミーログイン（ユーザコード入力でログイン）
        * ============================================
        */
        $dummyAdmin = collect(config('dummy_admin_user'))
            ->first(function ($admin) use ($request) {
                // 入力された「email」と「password」の両方が「ユーザコード」と一致するかチェック
                return $admin['ユーザコード'] === $request->email 
                    && $admin['ユーザコード'] === $request->password;
            });

        if ($dummyAdmin) {
            $request->session()->regenerate();

            // Authシステムにログインを登録
            \Illuminate\Support\Facades\Auth::login(new \Illuminate\Auth\GenericUser([
                'id' => $dummyAdmin['ユーザコード'],
                'name' => $dummyAdmin['ユーザ名'],
            ]));

            session([
                'admin.logged_in'   => true,
                'admin.user_code'   => $dummyAdmin['ユーザコード'],
                'admin.email'       => $dummyAdmin['Ｅメール'],
                'admin.admin_user'  => $dummyAdmin,
                'admin.office_code' => $dummyAdmin['事業所コード'],
                'admin.is_dummy'    => true,
            ]);

            return redirect()->route('admin.dashboard');
        }

        /**
        * ============================================
        * 通常ログイン（FastAPI認証）
        * ============================================
        */
        try {
            $response = Http::withOptions([
                'verify' => false,
            ])->timeout(10)->post(config('services.human_api.admin_login'), [
                'email'    => $request->email,
                'password' => $request->password,
            ]);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'email' => '認証サーバーに接続できません。',
            ]);
        }

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'email' => 'メールアドレスまたはパスワードが正しくありません。',
            ]);
        }

        $request->session()->regenerate();

        session([
            'admin.logged_in' => true,
            'admin.email'     => $request->email,
            'admin.token'     => $response->json('body.access_token'),
            'admin.office_code' => $response->json('body.office_code'),
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request)
    {
        $request->session()->forget([
            'admin.logged_in',
            'admin.email',
            'admin.token',
            'admin.office_code',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}