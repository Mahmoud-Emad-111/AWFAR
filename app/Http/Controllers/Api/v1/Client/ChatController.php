<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Events\Chat;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Client\MessageResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Driver;
use App\Models\Message;
use App\Models\Trip;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index($trip_id , $id)
    {
        $trip = Trip::where('id' , $trip_id)->first();
        if (!$trip) {
                return new ErrorResource(__('messages.trip_not_found'), 404);
        }
        if($trip->status != 'accepted'){
            return new ErrorResource(__('messages.trip_not_accepted'), 404);
        }
        if(!auth()->guard('api')->check()){
            return new ErrorResource(__('client.unauthenticated'), 401);
        }

        $messages = Message::where('sender', auth()->guard('api')->id())
            ->where(['receiver' => $id , 'trip_id' => $trip_id])
            ->orWhere('sender', $id)
            ->where('receiver', auth()->id())
            ->get();
        return count($messages) > 0
            ? MessageResource::collection($messages)
            : new ErrorResource(__('messages.no_messages_found'), 200);
    }

    public function store(Request $request , $trip_id)
    {
        $request->validate([
            'receiver' => 'required|exists:drivers,id',
            'message' => 'required|string',
        ]);

        $trip = Trip::where('id' , $trip_id)->first();

        if(!$trip){
            return new ErrorResource(__('messages.trip_not_found'), 404);
        }

        if($trip->status != 'accepted'){
            return new ErrorResource(__('messages.trip_not_accepted'), 404);
        }

        if(!auth()->guard('api')->check()){
            return new ErrorResource(__('client.unauthenticated'), 401);
        }
        $driver = Driver::where('id', $request->receiver)->first();
        if(!$driver){
            return new ErrorResource(__('client.not_found', ['attribute' => __('attributes.driver')]), 404);
        }
        $message = Message::create([
            'sender'        => auth()->guard('api')->id(),
            'trip_id'       => $trip_id,
            'receiver'      => $request->receiver,
            'message'       => $request->message,
        ]);
        event(new Chat($request->message, $trip_id));
        return new SuccessResource(__('messages.successfully_sent_message_to_driver'));
    }
}
