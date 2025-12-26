<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TripNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    private $client;
    public $data;
    public $trip_id;
    public $trip_number;
    public $price;
    public $time;
    public $date;
    public function __construct($client,$data,$trip_id,$trip_number,$price,$time,$date)
    {
        //
        $this->client=$client;
        $this->data=$data;
        $this->trip_id=$trip_id;
        $this->trip_number=$trip_number;
        $this->price=$price;
        $this->time=$time;
        $this->date=$date;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return ['TripNotification.'.$this->client];
    }

    public function broadcastAs()
    {
        return 'event';
    }
}
