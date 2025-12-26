<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeTrip extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_active',
        'price',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'price'         => 'decimal:2',
    ];

    public function data()
    {
        return $this->hasMany(TypeTripData::class);
    }
    public function getTranslatedDataAttribute()
    {
        if(app()->getLocale() == 'en') {
            return $this->data()->where('lang_id', 1)->first();
        }else{
            return $this->data()->where('lang_id', 2)->first();
        }

    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
