<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'room_id',
        'category',
        'sender_type',
        'body',
        'sent_at',
        'is_read',
        'read_at',
        'file_path',
        'file_name',
        'file_mime',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    public function room()
    {
        return $this->belongsTo(MessageRoom::class, 'room_id');
    }
}