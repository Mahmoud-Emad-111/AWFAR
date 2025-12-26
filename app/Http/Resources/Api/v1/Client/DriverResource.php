<?php

namespace App\Http\Resources\Api\v1\Client;

use App\Http\Resources\Api\v1\Client\MediaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'                               => $this->id,
            'full_name'                        => $this->full_name,
            'email'                            => $this->email,
            'phone'                            => $this->phone,
            'identity_number'                  => $this->identity_number,
            'national_id'                      => $this->national_id,
            'address'                          => $this->address,
            'driving_license'                  => $this->driving_license,
            'car_license'                      => $this->car_license,
            'car_model'                        => $this->car_model,
            'car_brand'                        => $this->car_brand,
            'car_color'                        => $this->car_color,
            'car_plate_number'                 => $this->car_plate_number,
            'is_active'                        => $this->is_active,
            'email_verified_at'                => $this->email_verified_at,
            'phone_verified_at'                => $this->phone_verified_at,
            'work_area'                        => $this->work_area,
            "media"                            => MediaResource::collection($this->media),
            'created_at'                       => $this->created_at,
            'updated_at'                       => $this->updated_at,
        ];
    }
}
