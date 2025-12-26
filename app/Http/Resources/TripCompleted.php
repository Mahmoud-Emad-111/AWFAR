<?php

namespace App\Http\Resources;

use App\Models\Client;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripCompleted extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $client=Client::find($this->client_id);
        return [
            'client'=>$client->full_name,
            'price'=>$this->price,
            'trip_number'=>$this->trip_number,

        ];
    }
}
