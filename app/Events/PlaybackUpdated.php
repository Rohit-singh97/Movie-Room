<?php

namespace App\Events;

use App\Models\Room;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PlaybackUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Room $room,
        public string $action,
        public float $currentTime,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('room.' . $this->room->slug),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'action' => $this->action,
            'current_time' => $this->currentTime,
            'is_playing' => $this->room->is_playing,
            'server_time' => now()->toISOString(),
        ];
    }

    public function broadcastAs(): string
    {
        return 'playback.updated';
    }
}
