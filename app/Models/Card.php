<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', // Add this line
        'card_number',
        'card_holder_name',
        'expiry_date',
    ];

    public function client() // Add this function
    {
        return $this->belongsTo(Client::class);
    }
}
