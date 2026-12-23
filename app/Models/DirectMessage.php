<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectMessage extends Model
{
    protected $fillable = ['from_user_id', 'to_user_id', 'body', 'reply_to_id', 'is_pinned'];

    public function from() { return $this->belongsTo(User::class, 'from_user_id'); }
    public function to()   { return $this->belongsTo(User::class, 'to_user_id'); }
    public function replyTo() { return $this->belongsTo(DirectMessage::class, 'reply_to_id'); }
    public function replies() { return $this->hasMany(DirectMessage::class, 'reply_to_id'); }
}
