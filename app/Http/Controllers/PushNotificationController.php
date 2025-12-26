<?php

namespace App\Http\Controllers;

use App\Http\Resources\TripCompleted;
use App\Models\Client;
use App\Models\Trip;
use App\Traits\NotificationTrait;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;


class PushNotificationController extends Controller
{
    use NotificationTrait;
    public function sendPushNotification()
    {
        $firebase = (new Factory)
            ->withServiceAccount(__DIR__.'/../../config/firebase_credentials.json');

        $messaging = $firebase->createMessaging();

        $message = CloudMessage::fromArray([
            'notification' => [
                'title' => 'Hello from Firebase!',
                'body' => 'This is a test notification.'
            ],
            'topic' => 'global'
        ]);

        $messaging->send($message);

        return response()->json(['message' => 'Push notification sent successfully']);

    }

    public function sendNotification(Request $request)
    {
        // $driver=auth()->user()->id;
         $data= Trip::whereBetween('start_at',[$request->from,$request->to])->Where('status','completed')->Where('driver_id',47)->get();
         $AllTrip=Trip::Where('driver_id',47)->count();

         return response()->json([
            'TripCompleted'=>TripCompleted::collection($data)->resolve(),
            'Percentage_completed_trips'=>(count($data)/$AllTrip)*100 . '%',
        ]);

    }
}

// <script type="module">
//   // Import the functions you need from the SDKs you need
//   import { initializeApp } from "https://www.gstatic.com/firebasejs/10.14.1/firebase-app.js";
//   // TODO: Add SDKs for Firebase products that you want to use
//   // https://firebase.google.com/docs/web/setup#available-libraries

//   // Your web app's Firebase configuration
//   const firebaseConfig = {
//     apiKey: "AIzaSyBY0xwKLHj3lqAHNMWB0OLCEzcxMC42j0I",
//     authDomain: "awfar-d3fd1.firebaseapp.com",
//     projectId: "awfar-d3fd1",
//     storageBucket: "awfar-d3fd1.appspot.com",
//     messagingSenderId: "24163870275",
//     appId: "1:24163870275:web:302cde944d157be6f4d6f6"
//   };

//   // Initialize Firebase
//   const app = initializeApp(firebaseConfig);
// </script>
