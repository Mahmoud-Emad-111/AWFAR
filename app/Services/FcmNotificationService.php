<?php

namespace App\Services;


use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

class FcmNotificationService
{
    public static function sendTokenFcm($token , $title , $body)
    {
        try {
            // Send notification to FCM
            $firebase = (new Factory)->withServiceAccount(storage_path(env('FIREBASE_CREDENTIALS_PATH','firebase_credentials.json')));
            $messaging = $firebase->createMessaging();

            $message = CloudMessage::fromArray([
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'token' => $token,
            ]);

            $response = $messaging->send($message);

            return $response;
        }catch (\Exception $e){
            return $e->getMessage();
        }
    }


    public static function sendTopicFcm()
    {
        // Send notification to FCM
    }
}
