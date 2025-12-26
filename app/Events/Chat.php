<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class Chat Implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public  int $trip_id;
    public string $message;
    /**
     * Create a new event instance.
     */
    public function __construct(string $message, int $trip_id)
    {
        $this->message      = $message;
        $this->trip_id      = $trip_id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {

        return [new PrivateChannel('chat.' . $this->trip_id)];
    }

    public function broadcastAs(): string
    {
        return 'chat';
    }
}
