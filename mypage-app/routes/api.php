<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Internal\ApiBridgeController;

/*
|--------------------------------------------------------------------------
| Internal API Routes
|--------------------------------------------------------------------------
| 127.0.0.1 からのアクセスのみ許可し、専用トークンを必要とします。
| URL: https://[domain]/vps/api/internal/...
*/

Route::prefix('internal')->middleware('internal.only')->group(function () {
    
    // スタッフの強制ログアウト (Session削除)
    Route::post('/revoke-staff/{id}', [ApiBridgeController::class, 'revokeStaff']);
    
    // ジョブのパージ (Queue削除)
    Route::post('/purge-job/{id}', [ApiBridgeController::class, 'purgeJob']);
    
});
