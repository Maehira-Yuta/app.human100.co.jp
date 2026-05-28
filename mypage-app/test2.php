<?php

// --- 設定情報 ---
$apiKey = '6591dc24-a84d-4c24-95d0-6a01ad4423b6';
$sharedSecret = 'gqbmzJ4TheekwDN';
$authEndpoint = 'https://api.cpaas.symphony.rakuten.net/auth/v1/token';

/**
 * JWT用のBase64URLエンコード関数
 */
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// --- 1. JWTの生成 ---

// ヘッダー
$header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);

// ペイロード
$now = time();
$payload = json_encode([
    'iss' => $apiKey,
    'iat' => $now - 10,        // 時刻ズレ対策
    'exp' => $now + 3600       // 1時間有効
]);

// 署名前のデータ作成
$base64UrlHeader = base64url_encode($header);
$base64UrlPayload = base64url_encode($payload);
$signatureInput = $base64UrlHeader . "." . $base64UrlPayload;

// HMAC-SHA256で署名を作成
$signature = hash_hmac('sha256', $signatureInput, $sharedSecret, true);
$base64UrlSignature = base64url_encode($signature);

// 完成したJWT
$jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;

print $jwt;
print "\n";
// --- 2. アクセストークンの取得 (curl) ---

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $authEndpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

// Basic認証ヘッダーを自前で作成する場合、あるいはcurlのオプションを使用
// -u "API_KEY:JWT" と同じ動作
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "$apiKey:$jwt");

$headers = [
    'Accept: application/json',
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo 'Curl Error: ' . curl_error($ch);
} else {
    $result = json_decode($response, true);
    if ($httpCode === 200) {
        echo "認証成功！\n";
        echo "Access Token: " . $result['access_token'] . "\n";
        // 以降、この access_token を API呼び出しの Authorization: Bearer に使用します
    } else {
        echo "認証失敗（HTTP $httpCode）\n";
        print_r($result);
    }
}

curl_close($ch);


