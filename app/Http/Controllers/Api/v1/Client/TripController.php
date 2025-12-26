<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Events\Notification;
use App\Events\TripsPending;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Trip\CreateTripRequest;
use App\Http\Requests\Api\Client\Trip\RequestDriverRequest;
use App\Http\Requests\Api\v1\Client\RateTrip\StoreRateRequest;
use App\Http\Requests\Api\v1\Client\Trip\RequestVisitPlace;
use App\Http\Requests\Api\v1\Client\Trip\StoreReportIssueRequest;
use App\Http\Resources\Api\v1\Client\TripResource;
use App\Http\Resources\Api\v1\Client\TypeTripResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Client;
use App\Models\Coupon;
use App\Models\Driver;
use App\Models\Rate;
use App\Models\ReportIssue;
use App\Models\Setting;
use App\Models\Trip;
use App\Models\TypeTrip;
use App\Models\TypeTripData;
use App\Traits\NotificationTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TripController extends Controller
{
    use NotificationTrait;
    protected function reportIssue(StoreReportIssueRequest $request)
    {
        try {
            DB::beginTransaction();

            ReportIssue::create([
                'trip_id' => $request->trip_id,
                'issue' => $request->issue,
            ]);

            DB::commit();
            return new SuccessResource([
                'message' => __('auth.issue_reported_successfully')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error($e->getMessage());
            return ErrorResource::error($e->getMessage(), 500);
        }
    }

    protected function trips(Request $request)
    {
        $trips = auth()->guard('api')->user()->trips()->paginate(config('app.pagination'));

        return count($trips) > 0
            ? TripResource::collection($trips)
            : TripResource::collection($trips)->additional([
                'message' => __('client.no_trips')
            ]);

    }

    public function tripDetails($id)
    {
        $trip = auth()->guard('api')->user()->trips()->find($id);

        return $trip
            ? (request()->has('simple') && request()->simple === 'true')
                ? TripResource::make($trip)
                : TripResource::make($trip)
            : ErrorResource::make(__('messages.trip_not_found', ['attribute' => __('attributes.trip')]), 404);


    }

    public function getNearDrivers(RequestDriverRequest $request)
    {
        $drivers = $this->nearDrivers($request->from_long, $request->from_lat, $request->distance);

        //send notification to drivers by firebase
        $title = 'New Trip';
        $body = 'New Trip Request';
        $data = [
            'trip_id'       => $request->trip_id,
            'from'          => $request->from,
            'to'            => $request->to,
            'from_long'     => $request->from_long,
            'from_lat'      => $request->from_lat,
            'to_long'       => $request->to_long,
            'to_lat'        => $request->to_lat,
        ];
        $this->sendNotification($drivers, $title, $body, $data);


        return count($drivers) > 0
            ? TripResource::collection($drivers)
            : TripResource::collection($drivers)->additional([
                'message' => __('client.no_drivers')
            ]);
    }

    public function requestVisitPlace(RequestVisitPlace $request)
    {
        try {
            //  $trip_data=TypeTripData::Where('type_trip_id',12)->get()[0];
            // return $trip_data->id;
            DB::beginTransaction();
            $client = Client::where('id', auth()->guard('api')->user()->id)->with('trips')->first();

            if (!$client) {
                return new ErrorResource(['message' => __('auth.client_not_found')], 404);

            }
              $type_trips = TypeTrip::get();
               DB::commit();
               return new SuccessResource([
                'message'   => __('messages.your_request_has_been_executed_successfully'),
                'from'      => $request->from,
                'to'        => $request->to,
                'type_trip' => TypeTripResource::collection($type_trips , $request->from_long, $request->from_lat, $request->to_long, $request->to_lat),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error($e->getMessage());
            return ErrorResource::error($e->getMessage(), 500);
        }
    }


    public function createTrip(CreateTripRequest $request)
    {
        try {
            DB::beginTransaction();
            $client = Client::where('id', auth()->guard('api')->user()->id)->first();

            if (!$client) {
                return new ErrorResource(['message' => __('auth.client_not_found')], 404);
            }

            $type_trip = TypeTrip::where('id', $request->type_trip_id)->first();
            if (!$type_trip) {
                return new ErrorResource(['message' => __('messages.type_trip_not_found')], 404);
            }

            //get coupon
            $coupon = Coupon::where('code', $request->coupon)->first();

            if ($coupon && $coupon->status == false) {
                return new ErrorResource(['message' => __('messages.coupon_not_active')], 404);
            }

            if ($coupon && $coupon->end_date < now()) {
                return new ErrorResource(['message' => __('messages.coupon_expired')], 404);
            }

          //create trip
            $trip = $client->trips()->create([
                'trip_number'   => 'TRIP-' . rand(1000, 9999),
                'type_trip_id'  => $request->type_trip_id,
                'from'          => $request->from,
                'to'            => $request->to,
                'from_long'     => $request->from_long,
                'from_lat'      => $request->from_lat,
                'to_long'       => $request->to_long,
                'to_lat'        => $request->to_lat,
                'start_at'      => now()->format('Y-m-d'),
                //price check if coupon is exist or not and calculate price
                'price'         => $coupon ? $request->price - $coupon->value : $request->price,
                'time'=>$request->time,
                'date'=>$request->date,
                'coupon_id'=>$coupon==''?null:$coupon->id,
            ]);

            if($request->payment_method_type == 'card'){
                $client->cards()->create([
                    'card_number'       => $request->card_number,
                    'card_holder_name'  => $request->card_holder_name,
                    'expiry_date'       => $request->expiry_date,
                ]);
            }
            //create payment method
            $trip->paymentMethod()->create([
                'trip_id'       => $trip->id,
                'card_id'       => $client->cards()->first()->id ?? null,
                'type'          => $request->payment_method_type,
            ]);

            //send notification to drivers by firebase
            $title = __('messages.new_trip_request_from_client');
            $body = [
                'trip_id'       => $trip->id,
                'from'          => $trip->from,
                'to'            => $trip->to,
                'from_long'     => $trip->from_long,
                'from_lat'      => $trip->from_lat,
                'to_long'       => $trip->to_long,
                'to_lat'        => $trip->to_lat,
                'coupon'        => $coupon ? $coupon->value : 0,
            ];

//             //محتاج اقرب سواقين فى نفس المنطقه الموجوده فيها الرحله
//             $drivers = Driver::where('status', 'active')->where('car_mode' , true)
//                 ->whereDoesntHave('trips', function ($query) {
//                     $query->where('status', 'accepted');
//                 })
//                 //where lat and long in range from setting model in database
//                 ->whereBetween('lat', [$trip->from_lat - Setting::first()->range_km, $trip->from_lat + Setting::first()->range_km])
//                 ->whereBetween('long', [$trip->from_long - Setting::first()->range_km, $trip->from_long + Setting::first()->range_km])
//                 ->get();
// //            dd($drivers);

//             //loop for all drivers and send notification to each driver
//             foreach ($drivers as $driver) {

//                 //if the first driver canceled the trip send notification to the second driver
//                 if ($driver->trips()->where('status', 'cancelled')->count() > 0) {
//                     continue;
//                 }

//                 //send notification to drivers by pusher
//                 event(new Notification($title, $body, $driver));
//             }

            event(new TripsPending($trip->from_long,$trip->from_lat,$trip->id));

            DB::commit();

            return new SuccessResource([
                'message' => __('messages.trip_created_successfully'),
                'trip'    => $trip->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            Log::channel('error')->error($e->getMessage());
            return new ErrorResource(['message' => $e->getMessage()], 500);
        }
    }


    protected  function rateDriver(StoreRateRequest $request , $trip_id , $driver_id)
    {
        try {
            DB::beginTransaction();
            $driver = Driver::find($driver_id);
            if ($driver) {
                $trip = Trip::where(['id' => $trip_id, 'client_id' => auth()->guard('api')->user()->id, 'driver_id' => $driver_id])->first();
                if ($trip) {

                Rate::create([
                    'client_id'     => auth()->guard('api')->user()->id,
                    'trip_id'       => $trip_id,
                    'driver_id'     => $driver_id,
                    'rate'          => $request->rate,
                    'comment'       => $request->comment,
                ]);

                DB::commit();
                return new SuccessResource([
                    'message' => __('messages.successfully_rated_for_driver')
                ]);
                } else {
                    return new ErrorResource(['message' => __('messages.trip_not_found')], 404);
                }
            } else {
                return new ErrorResource(['message' => __('messages.driver_not_found')], 404);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function cancelTrip($id)
    {
        try {
            DB::beginTransaction();
            $client = auth()->guard('api')->user();
            if (!$client) {
                return new ErrorResource(['message' => __('messages.client_not_found')], 404);
            }
            $trip = Trip::where(['id' => $id, 'client_id' => $client->id])->first();
            if (!$trip) {
                return new ErrorResource(['message' => __('messages.trip_not_found')], 404);
            }
            if ($trip->status == 'pending') {

                $trip->update(['status' => 'cancelled']);

                DB::commit();
                return new SuccessResource(['message' => __('messages.trip_canceled_successfully_before_acceptance')]);
            } else {
                return new ErrorResource(['message' => __('messages.trip_not_canceled')], 404);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error($e->getMessage());
            return new ErrorResource(['message' => $e->getMessage()], 500);
        }
    }

    protected  function cancelTripAfterAccept($id)
    {
        try {
            DB::beginTransaction();
            // $trip = auth()->guard('api')->user()->trips()->where('id', $id)->first();
            $trip=Trip::find($id);
            $driver=Driver::find($trip->driver_id);
            if (!$trip) {
                return new ErrorResource(['message' => __('messages.trip_not_found')], 404);
            }
            $trip->update(['status' => 'cancelled']);
            $this->SentNotification($driver->device_id,'Trip has been cancelled',$trip->trip_number);
            DB::commit();
            return new SuccessResource(['message' => __('messages.trip_canceled_successfully')]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('error')->error($e->getMessage());
            return new ErrorResource(['message' => $e->getMessage()], 500);
        }

    }


    private function distance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371)
    {
        // convert from degrees to radians
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $lonDelta = $lonTo - $lonFrom;
        $a = pow(cos($latTo) * sin($lonDelta), 2) +
            pow(cos($latFrom) * sin($latTo) - sin($latFrom) * cos($latTo) * cos($lonDelta), 2);
        $b = sin($latFrom) * sin($latTo) + cos($latFrom) * cos($latTo) * cos($lonDelta);

        $angle = atan2(sqrt($a), $b);
        return $angle * $earthRadius;   // return in kilometers



    }
    public function CancelTripDate(Request $request){

        $validate = Validator::make($request->all(), [
            'trip_id'=>'required|exists:trips,id'
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors());
        }
        $trip=Trip::find($request->trip_id)->update([
            'status'=>"cancelled",
            'date'=>null,
            'time'=>null,
        ]);
        return  $this->handelResponse('','The trip has been cancelled');
    }


}
