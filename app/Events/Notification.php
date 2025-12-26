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

class Notification Implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public  string $title;
    public  array $body;
    public  Driver $driver;



    /**
     * Create a new event instance.
     */
    public function __construct(string $title, array $body, Driver $driver)
    {
        $this->title        = $title;
        $this->body         = $body;
        $this->driver       = $driver;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        //use public channel
        return [new Channel('notification')];
    }

    public function broadcastAs(): string
    {
        return 'notification';
    }
}
