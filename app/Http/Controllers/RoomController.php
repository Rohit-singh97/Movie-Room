<?php

namespace App\Http\Controllers;

use App\Events\PlaybackUpdated;
use App\Events\RoomEnded;
use App\Models\Room;
use App\Models\RoomParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    public function index()
    {
        // return view('rooms.index');
     $rooms = Room::latest()->get();
    return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'video_url' => 'required|url|max:2048',
        ]);

        $hostName = $request->session()->get('host_name', 'Host');
        $hostId = $this->getOrCreateHostId($request);

        $slug = Str::slug($validated['name']) . '-' . Str::random(6);

        $room = Room::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'video_url' => $validated['video_url'],
            'host_id' => $hostId,
            'status' => 'waiting',
        ]);

        $request->session()->put('host_room_' . $room->id, true);

        return redirect()->route('rooms.host', $room->slug)
            ->with('success', 'Room created! Share the link to invite participants.');
    }

    public function hostView(Request $request, string $slug)
    {
        $room = Room::with(['participants'])->where('slug', $slug)->firstOrFail();

        return view('rooms.host', compact('room'));
    }

    public function show(Request $request, string $slug)
    {
        $room = Room::where('slug', $slug)->firstOrFail();

        if ($room->isEnded()) {
            return view('rooms.ended', compact('room'));
        }

        $participantId = $request->session()->get('participant_id_' . $room->id);
        if ($participantId) {
            $participant = RoomParticipant::find($participantId);
            if ($participant && $participant->isApproved()) {
                return redirect()->route('rooms.watch', [$slug, $participantId]);
            }
            if ($participant && $participant->status === 'pending') {
                return view('rooms.waiting', compact('room', 'participant'));
            }
        }

        return view('rooms.join', compact('room'));
    }

    public function watchView(Request $request, string $slug, int $participantId)
    {
        $room = Room::where('slug', $slug)->firstOrFail();
        $participant = RoomParticipant::findOrFail($participantId);

        if ($room->isEnded()) {
            return view('rooms.ended', compact('room'));
        }

        if (!$participant->isApproved()) {
            return redirect()->route('rooms.show', $slug);
        }

        return view('rooms.watch', compact('room', 'participant'));
    }

    public function updatePlayback(Request $request, string $slug)
    {
        $room = Room::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'action' => 'required|in:play,pause,stop,seek',
            'current_time' => 'required|numeric|min:0',
        ]);

        $isPlaying = match ($validated['action']) {
            'play' => true,
            'pause', 'stop' => false,
            'seek' => $room->is_playing,
            default => false,
        };

        $room->update([
            'is_playing' => $isPlaying,
            'current_time' => $validated['current_time'],
            'playback_updated_at' => now(),
            'status' => $room->status === 'waiting' && $isPlaying ? 'active' : $room->status,
        ]);

      broadcast(new PlaybackUpdated(
    $room,
    $validated['action'],
    $validated['current_time']
));


        return response()->json(['success' => true, 'room' => $room]);
    }

    public function endRoom(Request $request, string $slug)
    {
        $room = Room::where('slug', $slug)->firstOrFail();

        $room->update(['status' => 'ended', 'is_playing' => false]);

        broadcast(new RoomEnded($room));

        return response()->json(['success' => true]);
    }

    private function getOrCreateHostId(Request $request): int
    {
        $hostId = $request->session()->get('host_user_id');
        if (!$hostId) {
            $user = \App\Models\User::create([
                'name' => 'Host ' . Str::random(4),
                'email' => 'host_' . Str::random(8) . '@movieroom.local',
                'password' => bcrypt(Str::random(16)),
            ]);
            $hostId = $user->id;
            $request->session()->put('host_user_id', $hostId);
        }
        return $hostId;
    }
}
