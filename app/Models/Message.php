<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Message extends Model
{
    protected $fillable = ['user_id', 'room_id', 'body', 'read_at','type',
    'file_path'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function room()
    {
        return $this->belongsTo(ChatRoom::class, 'room_id');
    }
}