<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use Illuminate\Http\Request;

class ChatRoomController extends Controller
{
    // List all chat rooms
    public function index()
    {
        return ChatRoom::latest()->get();
    }

    // Create a new chat room
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:chat_rooms,name',
        ]);

        $room = ChatRoom::create([
            'name' => $request->name,
        ]);

        return response()->json(['room' => $room], 201);
    }
}
