<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;
    protected $fillable=[
        'client_id',
        'driver_id',
        'message',
        'sender'
    ];
    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function driver() {
        return $this->belongsTo(Driver::class);
    }
    protected $hidden=[
        'updated_at','driver_id','client_id'
    ];
    protected $casts = [
        'birthday'  => 'date:Y-m-d',
        'joined_at' => 'datetime:Y-m-d H:00',

    ];


}

