<?php

namespace App\Http\Controllers;

use App\Events\ParticipantJoinRequest;
use App\Events\ParticipantStatusUpdated;
use App\Models\Room;
use App\Models\RoomParticipant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function join(Request $request, string $slug)
    {
        $room = Room::where('slug', $slug)->firstOrFail();

        if ($room->isEnded()) {
            return back()->withErrors(['room' => 'This room has ended.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $participant = RoomParticipant::create([
            'room_id' => $room->id,
            'name' => $validated['name'],
            'session_id' => $request->session()->getId(),
            'status' => 'pending',
        ]);

        $request->session()->put('participant_id_' . $room->id, $participant->id);

        broadcast(new ParticipantJoinRequest($room, $participant));

        return view('rooms.waiting', compact('room', 'participant'));
    }

    public function approve(Request $request, string $slug, int $participant)
    {
        $room = Room::where('slug', $slug)->firstOrFail();
        $p = RoomParticipant::findOrFail($participant);

        $p->update([
            'status' => 'approved',
            'joined_at' => now(),
        ]);

        broadcast(new ParticipantStatusUpdated($room, $p, 'approved'));

        return response()->json(['success' => true, 'participant' => $p]);
    }

    public function reject(Request $request, string $slug, int $participant)
    {
        $room = Room::where('slug', $slug)->firstOrFail();
        $p = RoomParticipant::findOrFail($participant);

        $p->update(['status' => 'rejected']);

        broadcast(new ParticipantStatusUpdated($room, $p, 'rejected'));

        return response()->json(['success' => true]);
    }
}
