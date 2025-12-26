<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Trip extends Model
{
    use HasFactory , Notifiable;


    /**
     * Specifies the user's FCM token
     *
     * @return string|array
     */
    public function routeNotificationForFcm()
    {
        return $this->fcm_token;
    }

    protected $fillable = [
        'client_id',
        'driver_id',
        'type_trip_id',
        'coupon_id',
        'trip_number', // Add this line
        'from',
        'to',
        'start_at',
        'end_at',
        'status',
        'status_driver',
        'price',
        'from_long',
        'from_lat',
        'to_long',
        'to_lat',
        'trip_number',
        'date',
        'time',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function typeTrip()
    {
        return $this->belongsTo(TypeTrip::class);
    }

    public function rate()
    {
        return $this->hasOne(Rate::class);
    }

    public function reportIssue()
    {
        return $this->hasOne(ReportIssue::class);
    }

    public function paymentMethod()
    {
        return $this->hasOne(PaymentMethod::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
    public function trips_pending(){
        return $this->belongsToMany(Driver::class,'trips_pendings','trip_id');

    }

}
