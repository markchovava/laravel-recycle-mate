<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GettingStarted extends Model
{
    
    protected $fillable = [
        "id",
        "userId",
        "title",
        "content",
        "created_at",
        "updated_at",
    ];

    public function user(){
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
