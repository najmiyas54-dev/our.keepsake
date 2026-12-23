<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CredentialHistory extends Model
{
    protected $fillable = ['user_id', 'old_username', 'new_username', 'new_password'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
