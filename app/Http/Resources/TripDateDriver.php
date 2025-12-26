<?php

namespace App\Http\Resources;

use App\Models\Coupon;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripDateDriver extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $Driver=Driver::find($this->driver_id);
        $coupon=$this->coupon_id==null ? null :Coupon::find($this->coupon_id)->code;
        return [
            'trip_id'=>$this->id,
            'from'=>$this->from,
            'to'=>$this->to,
            'status'=>$this->status,
            'driver_status'=>$this->driver_status,
            'price'=>$this->price,
            'time'=>$this->time,
            'date'=>$this->date,
            'from_long'=>$this->from_long,
            'from_lat'=>$this->from_lat,
            'to_long'=>$this->to_long,
            'to_lat'=>$this->to_lat,
            'coupon'=>$coupon->code,

            'Driver'=>TripDriverResources::make($Driver)->resolve(),

        ];
    }
}
