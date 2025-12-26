<?php

namespace App\Traits;

use Illuminate\Support\Facades\Config;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;



trait NotificationTrait
{

    public function pushNotification($notification)
    {
        $auth_key = Config::get('app.firebase_server_key');

        $device_token = $notification['device_token'];

        $data = [
            'title' => $notification['title'],
            'body' => $notification['message'],
            'type' => $notification['type'],
        ];


//      $notification = [
//          'title' => $notification['title'] ,
//          'body' => $notification['message'],
//          'sound' => 'default',
//          "priority" => "high",
//          "mutable-content"=> 1,
//          'data' => $data
//      ];

        $fields = [
            'registration_ids' => $device_token,
//          'notification' => $notification,
            "content_available" => true,
            "ios"=>[
                "priority"=>"HIGH"
            ],
            'data' => $data,
            'sound' => 'default',
            "priority" => "HIGH",
            "mutable-content" => 1,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: key=' . $auth_key, 'Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);

        if ($result === FALSE) {
            die('FCM Send Error: ' . curl_error($ch));
        }

        curl_close($ch);
    }





    public function SentNotification($to,$title,$body){
        $firebase = (new Factory)->withServiceAccount(storage_path(env('FIREBASE_CREDENTIALS_PATH','firebase_credentials.json')));

        $messaging = $firebase->createMessaging();

        $message = CloudMessage::fromArray([
            'token' => $to,

            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ]);

        $messaging->send($message);
    }
}
