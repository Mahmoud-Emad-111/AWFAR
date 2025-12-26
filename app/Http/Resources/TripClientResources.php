<?php

namespace App\Http\Resources;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripClientResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $client=Client::with('rates')->find($this->client->id);
        return [
            'TripID'=>$this->id,
            "From"=>$this->from,
            "To"=>$this->to,
            'Price'=>$this->price,
            'From_long'=>$this->from_long,
            'From_lat'=>$this->from_lat,
            "To_long"=> $this->to_long,
            "To_lat"=> $this->to_lat,
            'date'=>$this->date,
            'time'=>$this->time,
            "Client"=>[
                'Full Name'=>$this->client->full_name,
                'Phone'=>$this->client->phone,
                'Client_id'=>$client->id,

            ],
        ];
    }
}
