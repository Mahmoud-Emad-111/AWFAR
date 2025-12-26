<?php

namespace App\Notification;

use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use Kreait\Firebase\Messaging\CloudMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class TripNotification extends Notification
{
    /**
     * Create a new notification instance.
     *
     * @return void
     */

    public function __construct($title , $body)
    {
        $this->title    = $title;
        $this->body     = $body;
    }
    public function via($notifiable)
    {
        return [FcmChannel::class];
    }



    public function toFCM($notifiable): CloudMessage
    {
        return CloudMessage::new()
            ->withDefaultSounds()
            ->withNotification([
                'title' => 'Order shipped',
                'body' => 'Your order for laptop is shipped.',
            ])
            ->withData([
                'orderId' => '#123'
            ]);
    }    }
