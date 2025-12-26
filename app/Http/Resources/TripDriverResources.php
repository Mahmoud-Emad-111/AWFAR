<?php

namespace App\Http\Resources;

use App\Http\Resources\Api\v1\Driver\MediaResource;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripDriverResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $Driver=Driver::find($this->id);
        $rates= $Driver->rates;
        $avrage=0;


        foreach ($rates as  $rate) {
            $avrage=$avrage+$rate->rate;
        }

        $avg_rate=$avrage==0 ? null : round($avrage/count($rates));

        return [
            'Driver_id'=>$this->id,
            'Full Name'=>$this->full_name,
            'Phone'=>$this->phone,
            'Car_Model'=>$this->car_model,
            'Car_brand'=>$this->car_brand,
            'Car_Color'=>$this->car_color,
            'Car_Number'=>$this->car_plate_number,
            'Rate'=>$avg_rate,
            'Media'=>MediaResource::collection($Driver->media),
        ];
    }
}
