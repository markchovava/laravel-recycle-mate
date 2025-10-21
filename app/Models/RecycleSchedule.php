<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecycleSchedule extends Model
{
    protected $fillable = [
        'id',
        'customerId',
        'recyclerId',
        'updated_at',
        'created_at',
        // --------- CENTER ------------
        'centerId',
        'centerName',
        'centerPhone',
        // --------- CUSTOMER ------------
        'customerName',
        'customerAddress',
        'customerPhone',
        'requestTime',
        'requestDate',
        'customerStatus',
        // ------------RECYCLER-----------
        'recyclerAddress',
        'recyclerPhone',
        'recyclerStatus',
        'collectionDate',
        'collectionTime',
    ];


    public function center(){
        return $this->belongsTo(RecycleCenter::class, 'centerId', 'id');
    }


    public function recycler(){
        return $this->belongsTo(User::class, 'recyclerId', 'id');
    }


    public function customer(){
        return $this->belongsTo(User::class, 'customerId', 'id');
    }
}
