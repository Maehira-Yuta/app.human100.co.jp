<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
         \Log::info('MessageSent constructor', ['id' => $message->id]);
        $this->message = $message;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.room.' . $this->message->room_id);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }

    public function broadcastWith()
    {
        \Log::info('broadcastWith fired', [
            'id' => $this->message->id,
            'file_path' => $this->message->file_path,
            'file_name' => $this->message->file_name,
            'file_mime' => $this->message->file_mime,
        ]);

        return [
            'id' => $this->message->id,
            'room_id' => $this->message->room_id,
            'category' => $this->message->category,
            'sender_type' => $this->message->sender_type,
            'body' => $this->message->body,
            'sent_at' => optional($this->message->sent_at)->format('Y/m/d H:i'),

            // 追加
            'file_path' => $this->message->file_path,
            'file_name' => $this->message->file_name,
            'file_mime' => $this->message->file_mime,
        ];
    }
}