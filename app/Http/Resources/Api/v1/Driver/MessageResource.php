<?php

namespace App\Http\Resources\Api\v1\Driver;

use App\Http\Resources\Api\v1\Admin\MediaResource;
use App\Http\Resources\Api\v1\Client\TripResource;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'                => $this->id,
            'sender'            => $this->sender,
            'receiver'          => $this->receiver,
            'message'           => $this->message,
            'trip_id'           => $this->trip_id,
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
            'trip'              => TripResource::make($this->whenLoaded('client')),

        ];
    }
}
