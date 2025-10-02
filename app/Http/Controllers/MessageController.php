<?php

namespace App\Http\Controllers;


use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\ChatRoom;
use App\Models\Message;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Log;
use PHPUnit\TextUI\XmlConfiguration\Logging\Logging;


class MessageController extends Controller
{
    public function index(ChatRoom $room)
    {
        return $room->messages()->with('user')->paginate(500);
    }


    public function store(Request $request, ChatRoom $room)
    {
        try {

            $request->validate([
                'body' => 'nullable|string',
                'type' => 'nullable|string|in:text,audio,video,image',
                'file' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:2048',
            ]);

            $path = null;
            if ($request->hasFile('file')) {
                $path = $request->file('file')->store('chat_media', 'public');
            }

            $message = Message::create([
                'user_id' => $request->user()->id,
                'room_id' => $room->id,
                'body' => $request->body ?? '',
                'type' => $request->type,
                'file_path' => $path ?? null,
            ]);

            // broadcast event

            broadcast(new MessageSent($message))->toOthers();

            return response()->json(['message' => $message], 201);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to send message', 'message' => $e->getMessage()], 500);

        }
    }

}