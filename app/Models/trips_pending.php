<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class trips_pending extends Model
{
    use HasFactory;
    protected $fillable=[
        'trip_id',
        'driver_id',
        'distance',
        // 'status'
    ];
    protected $hidden=[
        'updated_at',
        'created_at'
    ];
}
