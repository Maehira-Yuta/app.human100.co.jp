<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\MessageRoom;
use App\Models\PushSubscription;

class MessageController extends Controller
{
    /**
     * メッセージ画面表示
     */
    public function index(Request $request)
    {

        // dd(session()->all());

        \Log::info('MESSAGE INDEX SESSION', [
            'auth_userid' => session('auth.userid'),
            'office_code' => session('auth.staff.事業所コード'),
            'all' => session()->all(),
        ]);

        // タブ（contact / notification）
        $tab = $request->get('tab', 'contact');

        if (!in_array($tab, ['contact', 'notification'])) {
            $tab = 'contact';
        }

        // 外部認証のuser_id取得（あなたの実装に合わせて調整）
        $userId = session('auth.userid');

        if (!$userId) {
            return redirect('/login');
        }

        // ルーム取得（なければ作成）
        $officeCode = session('auth.staff.事業所コード');

        $room = MessageRoom::firstOrCreate(
            [
                'user_id' => $userId,
                'office_code' => $officeCode,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        // メッセージ取得（タブ別）
        $messages = Message::where('room_id', $room->id)
            ->where('category', $tab)
            ->orderBy('sent_at', 'asc')
            ->get();

        // 未読件数（タブ別）
        $unreadContactCount = Message::where('room_id', $room->id)
            ->where('category', 'contact')
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        $unreadNotificationCount = Message::where('room_id', $room->id)
            ->where('category', 'notification')
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        // 表示中タブの adminメッセージを既読にする
        Message::where('room_id', $room->id)
            ->where('category', $tab)
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return view('message.index', compact(
            'messages',
            'tab',
            'room',
            'unreadContactCount',
            'unreadNotificationCount'
        ));
    }

    /**
     * メッセージ送信（contactのみ）
     */
    public function send(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $userId = session('auth.userid');
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $officeCode = session('auth.staff.事業所コード');

        $room = MessageRoom::firstOrCreate(
            [
                'user_id' => $userId,
                'office_code' => $officeCode,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        $msg = Message::create([
            'room_id' => $room->id,
            'category' => 'contact',
            'sender_type' => 'user',
            'body' => $request->message,
            'sent_at' => now(),
            'is_read' => true,
            'read_at' => now(),
        ]);

        $room->update([
            'last_message_at' => now(),
        ]);


        \Log::info('EVENT BEFORE');
        event(new \App\Events\MessageSent($msg));
        \Log::info('EVENT AFTER');

        return response()->json([
            'id' => $msg->id,
            'sender_type' => $msg->sender_type,
            'body' => $msg->body,
            'sent_at' => $msg->sent_at->format('H:i'),
        ]);
        
    }

    public function savePushSubscription(Request $request)
    {
        $request->validate([
            'endpoint' => ['required', 'string'],
            'keys.p256dh' => ['required', 'string'],
            'keys.auth' => ['required', 'string'],
        ]);

        $userId = session('auth.userid');

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $officeCode = session('auth.staff.事業所コード');

        PushSubscription::updateOrCreate(
            [
                'endpoint' => $request->endpoint,
            ],
            [
                'user_id' => $userId,
                'office_code' => $officeCode,
                'public_key' => $request->input('keys.p256dh'),
                'auth_token' => $request->input('keys.auth'),
                'content_encoding' => 'aes128gcm',
            ]
        );

        return response()->json([
            'status' => 'ok',
        ]);
    }
}