<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TripsPending implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $from_long;
    public $from_lat;
    public $trip_id;


    /**
     * Create a new event instance.
     */
    public function __construct($from_long,$from_lat,$trip_id)
    {
        //
        $this->from_long = $from_long;
        $this->from_lat = $from_lat;
        $this->trip_id = $trip_id;

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return ['TripsPending'];
    }

    public function broadcastAs()
    {
        return 'event';
    }
}
