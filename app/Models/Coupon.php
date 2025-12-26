<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'value',
        'percentage',
        'max_use',
        'max_use_user',
        'start_date',
        'end_date',
        'status',
        'description'
    ];

    protected $casts = [
        'start_date'    => 'datetime',
        'end_date'      => 'datetime',
        'status'        => 'boolean'
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
