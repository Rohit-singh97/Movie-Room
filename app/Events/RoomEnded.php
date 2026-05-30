<?php

namespace App\Events;

use App\Models\Room;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoomEnded implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Room $room) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('room.' . $this->room->slug),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'room_slug' => $this->room->slug,
            'message' => 'The host has ended the session.',
        ];
    }

    public function broadcastAs(): string
    {
        return 'room.ended';
    }
}
