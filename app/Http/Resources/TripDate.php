<?php

namespace App\Http\Resources;

use App\Models\Client;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class  TripDate extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $client=Client::find($this->client_id);
        $rates= $client->rates;
        $avrage=0;


        foreach ($rates as  $rate) {
            $avrage=$avrage+$rate->rate;
        }

        $avg_rate=$avrage==0 ? null : $avrage/count($rates);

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
            'coupon'=>$coupon,
            "Client"=>[
                'Full Name'=>$client->full_name,
                'Phone'=>$client->phone,
                'Client_id'=>$client->id,
                'rate'=>$avg_rate
            ],
        ];
    }
}


