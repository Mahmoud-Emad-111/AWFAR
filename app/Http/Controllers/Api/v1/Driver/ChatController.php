<?php

namespace App\Http\Controllers\Api\v1\Driver;

use App\Events\Chat;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Driver\MessageResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Message;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function index($trip_id , $id)
    {
        try{
            DB::beginTransaction();

            $trip = Trip::where('id' , $trip_id)->first();

            if (!$trip) {
                return new ErrorResource(__('messages.trip_not_found'), 404);
            }

            if($trip->status != 'accepted'){
                return new ErrorResource(__('messages.trip_not_accepted'), 404);
            }

            $messages = Message::where('sender', auth()->guard('driver')->id())
                ->where(['receiver' => $id , 'trip_id' => $trip_id])
                ->orWhere('sender', $id)
                ->where('receiver', auth()->id())
                ->get();
            DB::commit();
            return count($messages) > 0
                ? MessageResource::collection($messages)
                : new ErrorResource(__('messages.no_messages_found'), 200);
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('error')->error('ChatController@index: '.$e->getMessage());
            return new ErrorResource($e->getMessage(), 500);
        }
    }


    public function store(Request $request , $trip_id)
    {
        try{
            DB::beginTransaction();
            $request->validate([
                'receiver' => 'required|exists:clients,id',
                'message' => 'required|string',
            ]);

            $trip = Trip::where('id' , $trip_id)->first();
            if(!$trip){
                return new ErrorResource(__('messages.trip_not_found'), 404);
            }
            if($trip->status != 'accepted'){
                return new ErrorResource(__('messages.trip_not_accepted'), 404);
            }

            $driver = Driver::where('id' , auth()->guard('driver')->id())->first();
            if(!$driver){
                return new ErrorResource(__('client.not_found', ['attribute' => __('attributes.driver')]), 404);
            }
            $client = Client::where('id', $request->receiver)->first();
            if(!$client){
                return new ErrorResource(__('message.client_not_found'), 404);
            }
            $message = Message::create([
                'receiver'      => $client->id,
                'trip_id'       => $trip_id,
                'sender'        => $driver->id,
                'message'       => $request->message,
            ]);
            event(new Chat($request->message, $trip_id));
            DB::commit();
            return new SuccessResource(__('messages.successfully_sent_message_to_client'));
        }catch(\Exception $e){
            DB::rollBack();
            Log::channel('error')->error('ChatController@store: '.$e->getMessage());
            return new ErrorResource($e->getMessage(), 500);
        }
    }
}
