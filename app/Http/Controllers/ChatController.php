<?php

namespace App\Http\Controllers;

use App\Events\message;
use App\Http\Requests\ChatRequest;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    //

    public function Store(ChatRequest $request){
        $chat = Chat::create([
            'client_id' => $request->client_id,
            'driver_id' => $request->driver_id,
            'message' => $request->message,
            'sender' => $request->sender,
        ]);

       $receiver= $request->sender=='client' ? 'Driver.'.$request->driver_id : 'Client.'.$request->client_id;
        event(new message($receiver,$chat));
       return $this->handelResponse($chat,'The message was sent successfully') ;
    }
    public function Get(Request $request){
        $validate = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'client_id'=>'required|exists:clients,id'
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors());
        }

        $messages=Chat::Where('driver_id',$request->driver_id)->Where('client_id',$request->client_id)->get();

        return $this->handelResponse($messages,'');
    }
    public function Delete(Request $request){
        $validate = Validator::make($request->all(), [
            'id' => 'required|exists:chats',
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors());
        }
        Chat::find($request->id)->delete();
        return $this->handelResponse('','The message has been successfully deleted');
    }

    public function Clear_Chat(Request $request){
        $validate = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'client_id'=>'required|exists:clients,id',
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors(),422);
        }

        Chat::Where('driver_id',$request->driver_id)->Where('client_id',$request->client_id)->delete();

        return $this->handelResponse('','All messages have been deleted');
    }

}


