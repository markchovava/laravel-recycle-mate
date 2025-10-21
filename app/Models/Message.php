<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
     protected $fillable = [
        "id",
        "userId",
        "name",
        "email",
        "title",
        "message",
        "created_at",
        "updated_at",
    ];

    public function user(){
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
