<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatRoom;
use App\Models\ChatMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{

// ================= USER =================

public function send(Request $request)
{
    if (!session()->has('user')) {
        return response()->json([
            'status' => 'login_required',
            'message' => 'Bạn cần đăng nhập để có thể chat'
        ], 200); // ❗ KHÔNG dùng 401
    }

    $request->validate([
        'message' => 'required'
    ]);

    $userId = session('user')['id'];

    $room = ChatRoom::firstOrCreate(
        ['user_id' => $userId],
        ['status' => 'open']
    );

    ChatMessage::create([
        'room_id' => $room->id,
        'sender'  => 'user',
        'message' => $request->message
    ]);

    $room->touch();

    return response()->json([
        'status' => 'success'
    ]);
}


public function getUserMessages()
{
    if (!session()->has('user')) return response()->json([]);

    $userId = session('user')['id'];


    $room = ChatRoom::where('user_id',$userId)->first();

    if (!$room) return response()->json([]);

    return ChatMessage::where('room_id',$room->id)
        ->orderBy('id')
        ->get();
}



// ================= ADMIN =================

public function getChatSessions()
{
    $rooms = ChatRoom::with('lastMessage')
            ->orderBy('updated_at','desc')
            ->get();

    $data = [];

    foreach($rooms as $room){

        $data[] = [
            'room_id' => $room->id,
            'user_id' => $room->user_id,
            'user_name' => $room->user->taikhoan ?? 'Khách',
            'last_message' => $room->lastMessage->message ?? '',
            'time' => $room->updated_at->diffForHumans()
        ];

    }

    return response()->json($data);
}



public function getAdminMessages($id)
{
    return ChatMessage::with('room.user')
        ->where('room_id', $id)
        ->orderBy('id')
        ->get();
}



public function adminReply(Request $request)
{
    try {
        $validated = $request->validate([
            'room_id' => 'required|integer|exists:chat_rooms,id',
            'message' => 'required|string|max:1000',
        ]);

        ChatMessage::create([
            'room_id' => $request->room_id,
            'sender'  => 'admin',
            'message' => $request->message,
        ]);

        $room = ChatRoom::find($request->room_id);
        if ($room) {
            $room->touch();
        }

        return response()->json(['status' => 'success']);
    } catch (\Exception $e) {
        // Không cần dấu \ nữa vì đã use Log
        Log::error('Lỗi admin reply: ' . $e->getMessage(), [
            'request' => $request->all(),
            'trace'   => $e->getTraceAsString()
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => 'Lỗi server: ' . $e->getMessage()
        ], 500);
    }
}

}