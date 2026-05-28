<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PushSubscription;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class MessageController extends Controller
{
    /**
     * チャット画面表示
     */
    public function index()
    {
        return view('admin.message.index');
    }

    /**
     * 事業所一覧取得（Ajax用）
     * dummy_office.php から取得する
     */
    public function offices()
    {
        $offices = config('dummy_office');

        return response()->json([
            "status_code" => 200,
            "body" => [
                "offices" => $offices,
            ]
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'max:10240'],
            'staff_code' => ['required'],
            'office_code' => ['required'],
        ]);

        $filePath = null;
        $fileName = null;
        $fileMime = null;

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            $filePath = $file->store('chat_files', 'public');

            $fileName = $file->getClientOriginalName();

            $fileMime = $file->getMimeType();
        }

        if (!$request->filled('message') && !$request->hasFile('file')) {
            return response()->json([
                'message' => 'メッセージまたはファイルを入力してください'
            ], 422);
        }

        $staffCode = $request->staff_code;
        $officeCode = $request->office_code;

        // ルームは必ず取得 or 作成
        $room = \App\Models\MessageRoom::updateOrCreate(
            [
                'user_id' => $staffCode,
                'office_code' => $officeCode,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        $message = \App\Models\Message::create([
            'room_id' => $room->id,
            'category' => 'contact',
            'sender_type' => 'admin',

            // null防止
            'body' => $request->message ?? '',

            // 追加
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_mime' => $fileMime,

            'sent_at' => now(),
            'is_read' => false,
        ]);

        $room->update([
            'last_message_at' => now(),
        ]);

        \Log::info('EVENT FIRED: ' . $message->id);

        event(new \App\Events\MessageSent($message));

        \Log::info('PUSH CALL BEFORE', [
            'staff_code' => $staffCode,
            'office_code' => $officeCode,
        ]);

        $this->sendPushNotificationToUser(
            $staffCode,
            $officeCode,
            '新着メッセージ',
            $request->message ?: 'ファイルが送信されました'
        );

        return response()->json([
            'status' => 'ok',
            'room_id' => $room->id,
            'message' => $message,
        ]);
    }

    /**
     * スタッフ一覧取得（Ajax用）
     * dummy_staff.php から取得して事業所コードで絞り込む
     */
    public function staff(Request $request)
    {
        $officeCode = $request->query('office_code');
        $gender = $request->query('gender');

        $staff = collect(config('dummy_staff'));

        // 事業所絞り込み
        if ($officeCode) {
            $staff = $staff->where('事業所コード', $officeCode);
        }

        // 性別絞り込み
        if ($gender) {
            $staff = $staff->where('性別', $gender);
        }

        return response()->json([
            "status_code" => 200,
            "body" => [
                "staff" => $staff->values(),
            ]
        ]);
    }

    /**
     * チャットスレッド取得（Ajax用）
     */
    public function thread($staffCode, Request $request)
    {
        $officeCode = $request->query('office_code');

        // room取得
        $room = DB::table('message_rooms')
            ->where('user_id', $staffCode)
            ->where('office_code', $officeCode)
            ->first();

        if (!$room) {
            return response()->json([
                "status_code" => 200,
                "body" => [
                    "staff_code" => $staffCode,
                    "messages" => [],
                ]
            ]);
        }

        // messages取得
        $messages = DB::table('messages')
            ->where('room_id', $room->id)
            ->orderBy('sent_at', 'asc')
            ->get();

        return response()->json([
            "status_code" => 200,
            "body" => [
                "staff_code" => $staffCode,
                "room_id" => $room->id,
                "messages" => $messages,
            ]
        ]);
    }

    private function sendPushNotificationToUser($staffCode, $officeCode, $title, $body)
    {

        \Log::info('PUSH METHOD START', [
            'staff_code' => $staffCode,
            'office_code' => $officeCode,
        ]);

        $subscriptions = PushSubscription::where('user_id', $staffCode)
            ->where('office_code', $officeCode)
            ->get();

        if ($subscriptions->isEmpty()) {
            \Log::info('PUSH SKIP: subscription not found', [
                'staff_code' => $staffCode,
                'office_code' => $officeCode,
            ]);
            return;
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => config('webpush.vapid.subject'),
                'publicKey' => config('webpush.vapid.public_key'),
                'privateKey' => config('webpush.vapid.private_key'),
            ],
        ]);

        foreach ($subscriptions as $sub) {
            $subscription = Subscription::create([
                'endpoint' => $sub->endpoint,
                'publicKey' => $sub->public_key,
                'authToken' => $sub->auth_token,
                'contentEncoding' => $sub->content_encoding ?: 'aes128gcm',
            ]);

            $payload = json_encode([
                'title' => $title,
                'body' => mb_strimwidth($body, 0, 80, '...'),
                'url' => route('message.index'),
            ], JSON_UNESCAPED_UNICODE);

            $webPush->queueNotification($subscription, $payload);
        }

        foreach ($webPush->flush() as $report) {
            if ($report->isSuccess()) {
                \Log::info('PUSH SENT: ' . $report->getEndpoint());
            } else {
                \Log::warning('PUSH FAILED', [
                    'endpoint' => $report->getEndpoint(),
                    'reason' => $report->getReason(),
                ]);
            }
        }
    }
}