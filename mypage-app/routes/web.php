<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

Broadcast::routes(['middleware' => ['web']]);

Route::get('/test-auth', function() {
    // 1. 宛先URL（SSHトンネル越しなので127.0.0.1）
    $url = 'https://127.0.0.1:8000/login';

    // 2. FastAPIへPOSTリクエストを送信
    $response = Http::withOptions([
        'verify' => false, // Mac側のオレオレ証明書を許可
    ])->post($url, [
//        'userid' => 'testuser',     // 先ほどSwaggerで登録したID
//        'password' => 'hoge', // 先ほどSwaggerで登録したパスワード
	'userid'=>'00001',
	'password' => 'password',
    ]);

    // 3. 結果を画面に表示して確認
    return [
        'status_code' => $response->status(), // 成功なら 200
        'body' => $response->json(),          // FastAPIからのレスポンス内容
    ];
});


Route::get('/demo_user', function () { return view('demo_user.index'); });
Route::get('/demo_user/intro', function () { return view('demo_user.intro'); });
Route::get('/demo_user/welcome', function () { return view('demo_user.welcome'); });
Route::get('/demo_user/forms', function () { return view('demo_user.forms'); });
Route::get('/demo_user/first-entry', function () { return view('demo_user.first-entry'); });
Route::get('/demo_user/job-detail', function () { return view('demo_user.job-detail'); });
Route::get('/demo_user/message', function () { return view('demo_user/message'); });

/*
|--------------------------------------------------------------------------
| First Entry
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\FirstEntryController;
Route::prefix('first-entry')->group(function () {
    Route::get('step/{step}', [FirstEntryController::class, 'show'])
        ->whereNumber('step')
        ->whereIn('step', range(1, 17))
        ->name('first-entry.show');

    Route::post('step/{step}', [FirstEntryController::class, 'store'])
        ->whereNumber('step')
        ->whereIn('step', range(1, 17))
        ->name('first-entry.store');
    Route::get('resend', [FirstEntryController::class, 'resendSmsCode'])
        ->name('first-entry.resend');
});


/*
|--------------------------------------------------------------------------
| After Login
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ScheduleController;

Route::middleware('external.auth')->group(function () {
    Route::get('/mypage', function () { return view('mypage.index'); })->name('mypage.index');

    // Message
    Route::get('/message', [MessageController::class, 'index'])->name('message.index'); // メッセージ画面表示
    Route::post('/message/send', [MessageController::class, 'send'])->name('message.send'); // メッセージ送信

    // search
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/search/{id}', [SearchController::class, 'show'])->name('search.show');

    // favorite
    Route::get('/favorite', [FavoriteController::class, 'index'])->name('favorite.index');

    // schedule
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
});


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;


Route::prefix('admin')->group(function () {

    Route::get('/login', [AdminLoginController::class, 'create'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'store'])->name('admin.login.post');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', function () {return view('admin.dashboard');})->name('admin.dashboard');


        // message
        Route::get('/message', [AdminMessageController::class, 'index'])->name('admin.message.index');
        Route::get('/api/offices', [AdminMessageController::class, 'offices'])->name('admin.api.offices');
        Route::get('/api/staff', [AdminMessageController::class, 'staff'])->name('admin.api.staff');
        Route::get('/message/thread/{staffCode}', [AdminMessageController::class, 'thread'])->name('admin.message.thread');
        Route::post('/message/send', [AdminMessageController::class, 'send']);


        Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('admin.logout');
    });

});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Force Logout
|--------------------------------------------------------------------------
*/
Route::get('/force-logout', function () {
    session()->flush();
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| push notifications
|--------------------------------------------------------------------------
*/

Route::post('/push-subscription', [\App\Http\Controllers\MessageController::class, 'savePushSubscription'])
    ->name('push.subscription.save');
