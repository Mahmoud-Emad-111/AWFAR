<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Bll\Lang;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Client\TypeTripResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Models\TypeTrip;
use Illuminate\Http\Request;

class TypeTripController extends Controller
{
    public function index()
    {
        $type_trips = TypeTrip::paginate(config('app.pagination'));

        return count($type_trips) > 0
            ? TypeTripResource::collection($type_trips)
            : ErrorResource::make(__('messages.no_type_trips' , ['attribute' => __('messages.type_trips')]) , 200);
    }

    public function show(Request $request, $id)
    {
        $lang_id = Lang::getSelectedLangId();
        $type_trip = TypeTrip::with(['data' => fn($q) => $q->where('lang_id', $lang_id)])->find($id);


        if(!$type_trip){
            return ErrorResource::make(__('messages.not_found' , ['attribute' => __('messages.type_trip')]) , 200);
        }

        return $type_trip
            ? ($request->has('simple') && $request->simple === 'true')
                ? new TypeTripResource($type_trip)
                : new TypeTripResource($type_trip->load(['trips' , 'media']))
            : ErrorResource::make(__('messages.not_found' , ['attribute' => __('messages.type_trip')]) , 200);
    }
}
