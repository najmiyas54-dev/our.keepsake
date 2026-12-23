<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['user_id', 'sender_name', 'content', 'reply', 'reply_by', 'reply_user_id', 'is_pinned'];

    public function user() { return $this->belongsTo(\App\Models\User::class); }
}
