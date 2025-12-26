<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Builder;

class Client extends Authenticatable
{
    use HasApiTokens, Notifiable, HasFactory, HasRoles , SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'full_name',
        'email',
        'phone',
        'address',
        'password',
        'is_active',
        'birth_date',
        'pin_code',
        'api_token',
        'device_id',
        
    ];


    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'is_active' => 'boolean',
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

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function cards() // Add this function
    {
        return $this->hasMany(Card::class);
    }

    public function scopeWithPendingOrCompletedStatus(Builder $query)
    {
        return $query->whereHas('trips', function (Builder $query) {
            $query->where('client_id', $this->id)->whereIn('status', ['pending']);
        });
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender');
    }

    public function sender(){
        return $this->morphMany(Message::class, 'senderable');
    }

    /**
     * Specifies the user's FCM token
     *
     * @return string|array
     */
    public function routeNotificationForFcm()
    {
        return $this->fcm_token;
    }

    public function balance()
    {
        return $this->hasOne(ClientBalance::class);
    }


}
