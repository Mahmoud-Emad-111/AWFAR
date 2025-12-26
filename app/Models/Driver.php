<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

    class Driver extends Authenticatable
{
    use HasApiTokens, Notifiable, HasFactory, HasRoles;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password',
        'identity_number', // 'national_id' is more common in Egypt
        'national_id',
        'address',
        'driving_license',
        'car_license',
        'car_model',
        'car_brand',
        'car_color',
        'car_plate_number',
        'is_active',
        'phone_verified_at',
        'pin_code',
        'api_token',
        'work_area',
        'lat',
        'long',
        'device_id',
        'status',

    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function rates()
    {
        return $this->hasMany(Rate::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    public function balance()
    {
        return $this->hasOne(Balance::class);
    }

    public function trips_pending(){
        return $this->belongsToMany(Client::class,'trips_pendings','driver_id');

    }

    }
