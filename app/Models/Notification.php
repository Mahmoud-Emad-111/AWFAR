<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'driver_id',
        'title',
        'body',
        'type',
        'is_read',
        'fcm_token',
        'fcm_response',
        'fcm_error',
    ];

    protected $casts = [
        'type'      => 'boolean', // '0' => 'client', '1' => 'driver
        'is_read'   => 'boolean',

    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

}
