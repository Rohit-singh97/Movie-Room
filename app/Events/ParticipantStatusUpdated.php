<?php

namespace App\Events;

use App\Models\Room;
use App\Models\RoomParticipant;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ParticipantStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Room $room,
        public RoomParticipant $participant,
        public string $status,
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
            'participant_id' => $this->participant->id,
            'status' => $this->status,
            'room_slug' => $this->room->slug,
        ];
    }

    public function broadcastAs(): string
    {
        return 'participant.status_updated';
    }
}
