<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeTripData extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_trip_id',
        'lang_id', // 'lang_id' is a foreign key to 'id' on 'languages' table
        'name',
        'description',
    ];

    public function typeTrip()
    {
        return $this->belongsTo(TypeTrip::class);
    }


}
