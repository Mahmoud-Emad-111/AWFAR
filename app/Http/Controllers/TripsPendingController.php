<?php

namespace App\Http\Controllers;

use App\Events\DriverNotification;
use App\Events\TripNotification;
use App\Events\ChangeStatusDriver;
use App\Events\ChanheStatusDriver;
use App\Http\Requests\TripsPending;
use App\Http\Resources\Notification;
use App\Http\Resources\TripClientResources;
use App\Http\Resources\TripDate;
use App\Http\Resources\TripDateDriver;
use App\Http\Resources\TripDriverResources;
use App\Http\Resources\TripPendingResources;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\trips_pending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TripsPendingController extends Controller
{
    //
    public function Store(TripsPending $request){
        trips_pending::create([
            'trip_id'=>$request->trip_id,
            'driver_id'=>$request->driver_id,
            'distance'=>$request->distance,
        ]);

      return  $this->handelResponse('','The driver has been successfully nominated');
    }
    ############### Send notifications to the nearest driver ################
    public function Send_to_the_nearest_driver(Request $request){

        $validate = Validator::make($request->all(), [
            'trip_id'=>'required|exists:trips_pendings,trip_id'
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors());
        }
        $driver=20000;
        $drivers=trips_pending::where('trip_id',$request->trip_id)->get();
        foreach ($drivers as $value) {
            $driver=$value->distance < $driver ?$value : $driver;
        }
         $data= TripPendingResources::make($driver)->resolve();
        event(new DriverNotification($driver->driver_id,$data));
        return $this->handelResponse('','A notification has been sent to the nearest driver');

    }

    public function TripRejected(Request $request){
        $validate = Validator::make($request->all(), [
            'driver_id' => 'required|exists:trips_pendings',
            'id'=>'required|exists:trips_pendings,trip_id'
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors());
        }
        trips_pending::Where('driver_id',$request->driver_id)->Where('trip_id',$request->id)->delete();
        $driver=200000;
        $drivers=trips_pending::where('trip_id',$request->trip_id)->get();
        foreach ($drivers as $value) {
            $driver=$value->distance < $driver ?$value : $driver;
        }
        $data= TripPendingResources::make($driver)->resolve();
        event(new DriverNotification($driver->driver_id,$data));
        return $this->handelResponse('','The trip was rejected and the trip was sent to another driver');
    }
    public function Accept(Request $request){
        $validate = Validator::make($request->all(), [
            'driver_id' => 'required|exists:trips_pendings',
            'id'=>'required|exists:trips_pendings,trip_id'
        ]);


        if ($validate->fails()) {
            return response()->json($validate->errors());
        }
        $trip=Trip::find($request->id);
        if($trip->status=='cancelled'){
            return $this->handelResponse('','The trip has been canceled by the user');
        }
          $trip=Trip::with('client')->find($request->id);
          $driver=Driver::with('rates')->find($request->driver_id);
          $Driver_Data= TripDriverResources::make($driver)->resolve();
        Trip::find($request->id)->update([
            'driver_id'=>$request->driver_id,
            'status'=>'accepted'
        ]);
        trips_pending::Where('trip_id',$request->id)->delete();

        event(new TripNotification($trip->client->id,$Driver_Data,$trip->id,$trip->trip_number,$trip->price,$trip->time,$trip->date));
       return  TripClientResources::make($trip)->resolve();
        // $this->handelResponse('','The trip was accepted');
    }

    public function ChangeStatusDriver(Request $request){
        $validate = Validator::make($request->all(), [
            'trip_id'=>'required|exists:trips,id',
            'status'=>'required|in:meeting,waiting,going,completed'
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors());
        }
        $trip=Trip::find($request->trip_id);
        if($request->status=='completed'){
            $trip->update([
                'date'=>null,
                'time'=>null,
                'status'=>$request->status,
            ]);
        }
        $trip->status_driver=$request->status;
        $trip->save();
        event(new ChanheStatusDriver($trip->client_id,$request->status) );
        return $this->handelResponse('','The status has been updated and a notification has been sent to the client');
    }



    public function Get_Client_Trip_Date(){
        $client=auth()->user();
         $data=Trip::Where('client_id',$client->id)->where('date','!=',null)->Where('driver_id','!=',null)->Where('status','!=','cancelled')->get();
        return TripDateDriver::collection($data)->resolve();

    }

    public function Get_Driver_Trip_Date(){
        $driver=auth()->user();
         $data=Trip::Where('driver_id',$driver->id)->where('date','!=',null)->Where('status','!=','cancelled')->get();
        return TripDate::collection($data)->resolve();

    }


    public function Get_Notifications(){
     $data=auth()->user()->notifications;
        return Notification::collection($data)->resolve();
    }



}
