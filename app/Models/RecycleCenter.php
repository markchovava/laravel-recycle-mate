<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;




class RecycleCenter extends Model
{
    
    protected $fillable = [
        'id', 
        'userId', 
        'name', 
        'address', 
        'phone', 
        'email', 
        'description', 
        'city', 
        'province', 
        'postalCode',
        'latitude', 
        'longitude', 
        'weekdayOpenTime', 
        'weekdayCloseTime', 
        'weekendOpenTime', 
        'weekendCloseTime', 
        'holidayOpenTime', 
        'holidayCloseTime', 
        'image',
        'created_at', 
        'updated_at', 
    ];


    public function user(){
        return $this->belongsTo(User::class, 'userId', 'id');
    }

}
