<?php

namespace App\Http\Resources\Api\v1\Client;

use App\Http\Resources\Api\v1\Client\MediaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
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
            'id'                                => $this->id,
            'first_name'                        => $this->first_name,
            'last_name'                         => $this->last_name,
            'full_name'                         => $this->full_name,
            'email'                             => $this->email,
            'phone'                             => $this->phone,
            'address'                           => $this->address,
            'birth_date'                        => $this->birth_date,
            'is_active'                         => $this->is_active == 1 ? true : false,
            "media"                             => $this->media()->latest()->first() ? new MediaResource($this->media()->latest()->first()) : null,
            'cards'                             => CardResource::collection($this->cards),
            'created_at'                        => $this->created_at,
            'updated_at'                        => $this->updated_at,
        ];
    }
}
