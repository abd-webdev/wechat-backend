<?php

namespace App\Http\Controllers;


use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\ChatRoom;
use App\Models\Message;
use Exception;
use Illuminate\Http\Request;
use Log;
use PHPUnit\TextUI\XmlConfiguration\Logging\Logging;


class MessageController extends Controller
{
    public function index(ChatRoom $room)
    {
        return $room->messages()->latest()->paginate(50);
    }


    public function store(Request $request, ChatRoom $room)
    {
        try{

            $request->validate(['body' => 'required|string']);
            
        $message = Message::create([
            'user_id' => $request->user()->id,
            'room_id' => $room->id,
            'body' => $request->body,
        ]);

        // broadcast event
        logger()->info('Before Broadcasting message', ['message' => $message->toArray()]);
        broadcast(new MessageSent($message))->toOthers();
        logger()->info('After Broadcasting message', ['message' => $message->toArray()]);
        
        return response()->json(['message' => $message], 201);
    }catch(Exception $e){
        return response()->json(['error' => 'Failed to send message', 'message' => $e->getMessage()], 500);

    }
    }

}