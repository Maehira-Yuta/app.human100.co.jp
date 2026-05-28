<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RakutenSmsService
{
    protected $baseUrl = 'https://api.cpaas.symphony.rakuten.net';
    protected $senderId;
    protected $apiKey;
    protected $secret;

    public function __construct()
    {
        $this->senderId = config('services.rakuten_cpaas.sender_id');
        $this->apiKey = config('services.rakuten_cpaas.apikey');
	$this->secret = config('services.rakuten_cpaas.secret');
    }

    /**
     * 1) JWTトークンの取得
     */

    private function getToken()
{
    if (!$this->apiKey || !$this->secret) {
        Log::error('楽天APIキーまたはシークレットが空です。');
        return null;
    }

    // Basic認証として apiKey と secret をセットし、GETリクエストを送信
    $response = Http::withBasicAuth($this->apiKey, $this->secret)
        ->get("{$this->baseUrl}/auth/v1/token");

    if ($response->successful()) {
        return $response->json('jwt_token');
    }

    Log::error('楽天 CPaaS Auth Failed (Basic Auth)', [
        'status' => $response->status(),
        'body' => $response->json(),
    ]);

    return null;
}
    
    


    /**
     * 2) 認証コード(PIN)の送信リクエスト
     */
    public function sendPin($phoneNumber)
    {
        $token = $this->getToken();
        if (!$token) {
		Log::error('楽天トークン取得失敗');

		return ['success' => false];
         }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}", // 仕様に基づきBearer付与
            'Accept' => 'application/json',
        ])->post("{$this->baseUrl}/twofa/v1/request", [
            'to' => $phoneNumber,
            'language' => 'ja_JP',
            'outcome_url' => 'http://dummy.com',
            'from' => $this->senderId, // 登録済みの送信者ID
            'api_key' => $this->apiKey,
            'customization' => [
                'pin_length' => '6', // 認証コードの長さ
                'message_text' => '認証コードは ${pin} です。',
                'workflow' => 'sms'
            ]
        ]);
	// --- ここでログを出力する ---
    	\Log::info('Rakuten API Status: ' . $response->status());
    	\Log::info('Rakuten API Response Body: ' . $response->body());

    	if ($response->failed()) {
        	\Log::error('Rakuten API Request Failed: ' . $response->body());
        	return ['success' => false, 'result_message' => 'API Request Failed'];
    	}
        return $response->json(); // request_idが含まれる
    }


/**
 * 再送用APIの実行
 */
public function resendPin($requestId)
{
    $token = $this->getToken();
    if (!$token) return ['success' => false, 'message' => 'Auth Token Error'];

    // エンドポイント URL: https://.../twofa/v1/re-send-pin/$request_id
    $response = Http::withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
        'Content-Type' => 'application/json; charset=UTF-8',
    ])->post("{$this->baseUrl}/twofa/v1/re-send-pin/{$requestId}");

    return $response->json();
}


    /**
     * 3) PINの一致確認
     */
    public function verifyPin($requestId, $pin)
    {
        $token = $this->getToken();
        if (!$token) {
            Log::error('楽天トークン取得失敗 (verifyPin)');
            return ['success' => false];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Accept' => 'application/json',
        ])->post("{$this->baseUrl}/twofa/v1/pin/{$requestId}", [
            'pin' => $pin
        ]);

        Log::info('Rakuten verifyPin Status: ' . $response->status());
        Log::info('Rakuten verifyPin Body: ' . $response->body());

        if ($response->failed()) {
            Log::error('Rakuten verifyPin Failed', ['status' => $response->status(), 'body' => $response->json()]);
            return ['success' => false];
        }

        $body = $response->json() ?? [];

        // APIが success キーを返さない場合は HTTP 2xx を成功とみなす
        if (!isset($body['success'])) {
            $body['success'] = true;
        }

        return $body;
    }
}
