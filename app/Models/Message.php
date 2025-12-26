<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'sender',
        'receiver',
        'message',
        'is_read',
        'is_deleted',
    ];

    public function sender()
    {
        return $this->belongsTo(Client::class);
    }

    public function receiver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
