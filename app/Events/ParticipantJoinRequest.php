<?php

namespace App\Events;

use App\Models\Room;
use App\Models\RoomParticipant;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ParticipantJoinRequest implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Room $room,
        public RoomParticipant $participant,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('room.' . $this->room->slug . '.host'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'participant_id' => $this->participant->id,
            'name' => $this->participant->name,
            'status' => $this->participant->status,
        ];
    }

    public function broadcastAs(): string
    {
        return 'participant.join_request';
    }
}
