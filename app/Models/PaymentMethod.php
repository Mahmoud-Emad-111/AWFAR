<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'card_id',
        'type',
        'name',
        'description',
    ];


    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
