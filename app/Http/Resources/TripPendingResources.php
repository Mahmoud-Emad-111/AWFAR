<?php

namespace App\Http\Resources;

use App\Models\Client;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripPendingResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request)
    {
         $data=Trip::all()->find($this->trip_id);
        $client=Client::find($data->client_id);

        return [
            'Trip-id'=>$data->id,
            'from'=>$data->from,
            "to"=>$data->to,
            "price"=>$data->price,
            "from_long"=> $data->from_long,
            "from_lat"=>$data->from_lat,
            "to_long"=>$data->to_long,
            "to_lat"=>$data->to_lat,
            "Client_Name"=>$client->full_name,
            'time'=>$data->time,
            'date'=>$data->date,
        ];
    }
}
