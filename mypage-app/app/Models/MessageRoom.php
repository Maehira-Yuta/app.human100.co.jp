<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageRoom extends Model
{
    protected $table = 'message_rooms';

    protected $fillable = [
        'user_id',
        'office_code',
        'last_message_at',
    ];

    public function messages()
    {
        return $this->hasMany(Message::class, 'room_id');
    }
}