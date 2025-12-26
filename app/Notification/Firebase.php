<?php

namespace App\Notification;

class Firebase
{
    private $title;
    private $body;
    private $tokens;

    public static function withTitle($title)
    {
        $instance = new self();
        $instance->title = $title;
        return $instance;
    }

    public function withBody($body)
    {
        $this->body = $body;
        return $this;
    }

    public function withTokens($tokens)
    {
        $this->tokens = $tokens;
        return $this;
    }

    public function send()
    {
        // send notification to firebase

        $url = 'https://fcm.googleapis.com/fcm/send';
        $fields = [
            'registration_ids' => $this->tokens,
            'notification' => [
                'title' => $this->title,
                'body' => $this->body,
            ],
        ];

        $headers = [
            'Authorization : key=AAAAGxzfFVE:APA91bFioI8D9euQr2Eq6Ltzr003hAct9-Ch8Mez4MSfiyIOOwdOpMvDVFUzj1TRCDLcaWock_aOIMIUvoTYgXBtTYFDnmlYN8gX6xvy3rzTejLoM0ArxC7Jhi_fBpGM2y1vUyvURs8y',
            'Content-Type : application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        curl_close($ch);
        return $result;

    }

}
