<?php

namespace App\Http\Resources\Api\v1\Client;

use App\Models\TypeTripData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TypeTripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $distance = $this->distance($request->from_lat , $request->from_long , $request->to_lat , $request->to_long);
        $distance = $distance / 1000;
        $distance = round($distance, 2);
        $price = $distance * $this->price;
        $price = round($price, 2);
        //  $trip_data=TypeTripData::Where('type_trip_id',$this->id)->get();
//        dd($price);
        return [
            'id'                    => $this->id,
            'name'                  => isset($this->TranslatedData) ? $this->TranslatedData->name : $this->data()->first()?->name,
            'lang_id'               => isset($this->TranslatedData) ? $this->TranslatedData->lang_id : $this->data()->first()?->lang_id,
            'description'           => isset($this->TranslatedData) ? $this->TranslatedData->description : ($this->data()->first() ? $this->data()->first()->description : null),
            'price'                 => $price,
            'is_active'             => $this->is_active ? true : false,
            'media'                 => MediaResource::collection($this->media),
        ];
    }

    private function distance($latitudeFrom, $longitudeFrom, $latitudeTo, $lonTo, $earthRadius = 6371)
    {
        // convert from degrees to radians
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);

        $lonDelta = $lonTo - $lonFrom;
        $a = pow(cos($latTo) * sin($lonDelta), 2) +
            pow(cos($latFrom) * sin($latTo) - sin($latFrom) * cos($latTo) * cos($lonDelta), 2);
        $b = sin($latFrom) * sin($latTo) + cos($latFrom) * cos($latTo) * cos($lonDelta);

        $angle = atan2(sqrt($a), $b);
        return $angle * $earthRadius;   // return in kilometers



    }
}
