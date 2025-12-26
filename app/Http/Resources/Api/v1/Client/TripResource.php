<?php

namespace App\Http\Resources\Api\v1\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
             'id'               => $this->id,
             'trip_number'      => $this->trip_number,
             'from'             => $this->from,
             'to'               => $this->to,
             'start_at'         => $this->start_at,
             'end_at'           => $this->end_at,
             'status'           => $this->status,
             'rate'             => $this->rate ? $this->rate->rate : null,
             'price'            => $this->price,
             'coupon'           => $this->coupon ? $this->coupon->value : null,
             'total_price'      => $this->coupon ? $this->price - $this->coupon->value : $this->price,
             'created_at'       => $this->created_at,
             'updated_at'       => $this->updated_at,
             'type_trip'        => TypeTripResource::make($this->typeTrip),
              'client'            => ClientResource::make($this->client)->only(['id' , 'name' , 'email' , 'address' , 'birth_date' , 'is_active' , 'media' ]),
             'driver'            => DriverResource::make($this->driver),
         ];
    }
}
