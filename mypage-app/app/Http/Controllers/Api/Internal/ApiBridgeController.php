<?php

namespace App\Http\Controllers\Api\Internal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ApiBridgeController extends Controller
{
    /**
     * 求人情報のキャッシュを削除する
     */
    public function purgeJob($id)
    {
        // キー名は実際の設計に合わせて変更してください
        $cacheKey = "job_detail_{$id}";
        
        Cache::forget($cacheKey);

        Log::info("On-premise command: Cache purged for job {$id}");

        return response()->json([
            'status' => 'success',
            'message' => "Job {$id} cache cleared."
        ]);
    }

    /**
     * 特定スタッフの全セッションを破棄（強制ログアウト）
     */
    public function revokeStaff($staffId)
    {
        // 1. セッションの実体がRedisにある場合、全セッションから該当ユーザーを探す
        // 注意: セッションドライバが 'redis' である必要があります
        $redis = Redis::connection();
        $prefix = config('database.redis.options.prefix');
        $keys = $redis->keys('*_session:*'); // Laravelのセッションキーのパターン

        $count = 0;
        foreach ($keys as $key) {
            // プレフィックスを除去してデータ取得
            $sKey = str_replace($prefix, '', $key);
            $data = unserialize(unserialize($redis->get($sKey)));

            // セッションデータ内に staff_id または user_id が一致するか確認
            if (isset($data['login_staff_id']) && $data['login_staff_id'] == $staffId) {
                $redis->del($sKey);
                $count++;
            }
        }

        Log::warning("On-premise command: Revoked {$count} sessions for staff {$staffId}");

        return response()->json([
            'status' => 'success',
            'revoked_sessions' => $count
        ]);
    }
}
