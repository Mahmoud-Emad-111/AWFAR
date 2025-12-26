<?php

namespace App\Http\Controllers\Api\v1\Driver;

use App\Events\Notification;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Driver\StoreRateClient;
use App\Http\Requests\Api\v1\Driver\Trip\AcceptedTripRequest;
use App\Http\Requests\Api\v1\Driver\Trip\UpdateStatus;
use App\Http\Resources\Api\v1\Client\TripResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Models\Client;
use App\Models\ClientBalance;
use App\Models\DriverBalance;
use App\Models\Rate;
use App\Models\Setting;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripController extends Controller
{

    protected function rateTrip(StoreRateClient $request , $trip_id , $client_id)
    {
        try{
            DB::beginTransaction();
            $client = Client::find($client_id);
            if($client){
                $trip = Trip::where(['id' => $trip_id , 'client_id' => $client_id , 'driver_id' => auth()->guard('driver')->id()])->first();
                if($trip){

                    Rate::create([
                       'driver_id'      => auth()->guard('driver')->id(),
                        'client_id'     => $client_id,
                        'trip_id'       => $trip_id,
                        'rate'          => $request->rate,
                        'comment'       => $request->comment,
                    ]);

                    DB::commit();
                    return response()->json([
                        'message' => __('messages.successfully_rated_for_client')
                    ]);
                }else{
                    return (new ErrorResource(['message' => __('messages.trip_not_found')]))->response()->setStatusCode(404);
                }
            }else{
                return (new ErrorResource(['message' => __('messages.client_not_found')]))->response()->setStatusCode(404);
            }
        }catch (\Exception $e){
            DB::rollBack();
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function getTrips()
    {
        try{
            $trip = Trip::
                where('status' , 'accepted')
                ->where('end_at' , null)
                ->where('driver_id' , auth()->guard('driver')->id())
                ->first();
            return $trip
                ? TripResource::make($trip)
                : TripResource::make($trip)
                    ->additional([
                    'message' => __('messages.no_trips')
                ]);

        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function getMyTrips()
    {
        try{
            $trips = Trip::where('driver_id' , auth()->guard('driver')->id())->orderBy('id' , 'desc')->get();
            return TripResource::collection($trips);
        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function getTrip($trip_id)
    {
        try{
            $trip = Trip::where('driver_id' , auth()->guard('driver')->id())->find($trip_id);

            return $trip
                ? (request()->has('simple') && request()->simple === 'true')
                    ? TripResource::make($trip)
                    : TripResource::make($trip)
                : (new ErrorResource(['message' => __('messages.trip_not_found')]))->response()->setStatusCode(404);

        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function acceptTrip($trip_id)
    {
        try{
            $trip = Trip::find($trip_id);
//            if($trip->status != 'pending'){
//                return (new ErrorResource(['message' => __('messages.please_check_trip_status')]))->response()->setStatusCode(400);
//            }

            if($trip){
//                if($trip->driver_id == null || $trip->driver_id == auth()->guard('driver')->id()){
                    $trip->update([
                        'status'    => 'accepted',
                        'driver_id' => auth()->guard('driver')->id(),
                        'start_at'  => now(),
                    ]);
                    //send notification to client
                    event(new Notification($title = 'Trip Status' , $body = ['status' => 'accepted'] , $driver = $trip->driver));
                    return response()->json([
                        'message' => __('messages.successfully_driver_accepted_trip')
                    ]);

//                }else{
//                      return (new ErrorResource(['message' => __('messages.driver_not_found')]))->response()->setStatusCode(404);
//                }
            }else{
                return (new ErrorResource(['message' => __('messages.trip_not_found')]))->response()->setStatusCode(404);
            }
        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function rejectTrip($trip_id)
    {
        try{
            $trip = Trip::find($trip_id);
//            if($trip->status != 'pending'){
//                return (new ErrorResource(['message' => __('messages.please_check_trip_status')]))->response()->setStatusCode(400);
//            }
            if($trip){
                if($trip->driver_id == null || $trip->driver_id == auth()->guard('driver')->id()){
                    $trip->update([
                        'status'    => 'cancelled' ?? '',
                        'driver_id' => auth()->guard('driver')->id(),
                    ]);

                    //send notification to client
                    event(new Notification($title = 'Trip Status' , $body = ['status' => 'cancelled'] , $driver = $trip->driver));
                    return response()->json([
                        'message' => __('messages.successfully_driver_rejected_trip')
                    ]);

                }else{
                    return (new ErrorResource(['message' => __('messages.driver_not_found')]))->response()->setStatusCode(404);
                }
            }else{
                return (new ErrorResource(['message' => __('messages.trip_not_found')]))->response()->setStatusCode(404);
            }
        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    public function updateStatus(UpdateStatus $request , $trip_id)
    {

        try{
            $trip = Trip::find($trip_id);
            if($trip){
                $trip->update([
                    'status_driver' => $request->status
                ]);
                //send notification to client
                event(new Notification($title = 'Trip Status' , $body = ['status' => $request->status] , $client = [$trip->client]));
                return response()->json([
                    'message' => __('messages.successfully_updated_status')
                ]);
            }else{
                return (new ErrorResource(['message' => __('messages.trip_not_found')]))->response()->setStatusCode(404);
            }
        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

    protected function addCharge(Request $request , $trip_id)
    {
        try{
           $trip = Trip::find($trip_id);
           if(!$trip){
               return (new ErrorResource(['message' => __('messages.trip_not_found')]))->response()->setStatusCode(404);
           }
           $driver_balance = DriverBalance::where('driver_id' , auth()->guard('driver')->id())->first();

                $trip->update([
                    'end_at' => now(),
                    'status' => 'completed',
                ]);
              $client_balance = ClientBalance::where('client_id' , $trip->client_id)->first();

                $trip_cost = $trip->price;
                $trip_cost = $trip_cost - $request->charge;

                if($request->charge < $trip_cost){
                    $driver_balance->update([
                        'balance' => $driver_balance->balance - $trip_cost
                    ]);
                }else{
                    DriverBalance::create([
                        'driver_id' => auth()->guard('driver')->id(),
                        'balance'   => $trip_cost
                    ]);
                }

                if($request->charge > $trip_cost){
                    $client_balance->update([
                        'balance' => $client_balance->balance - $trip_cost
                    ]);
                }

                return response()->json([
                    'message' => __('messages.successfully_added_charge')
                ]);
        }catch (\Exception $e){
            Log::channel('error')->error($e->getMessage());
            return (new ErrorResource(['message' => $e->getMessage()]))->response()->setStatusCode(500);
        }
    }

}
