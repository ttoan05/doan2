<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ChatMessage;

class ChatRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status'
    ];

    // Lấy tin nhắn cuối
    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class, 'room_id')
                    ->latestOfMany();
    }

    // Lấy toàn bộ tin nhắn
    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'room_id');
    }
    // app/Models/ChatRoom.php
    public function user()
    {
        return $this->belongsTo(\App\Models\TaiKhoan::class, 'user_id');
    }

}