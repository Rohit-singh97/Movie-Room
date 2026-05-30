@extends('layouts.app')
@section('title', 'Host: ' . $room->name)
@push('styles')
<style>
    .video-wrap { position: relative; background: #000; border-radius: 10px; overflow: hidden; aspect-ratio: 16/9; }
    .video-wrap video { width: 100%; height: 100%; display: block; }
    .controls { background: #1a1a2e; border: 1px solid #2a2a4a; border-radius: 10px; padding: 18px 24px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .controls .btn { min-width: 90px; }
    .participant-item { background: #0f0f1a; border: 1px solid #2a2a4a; border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
    .share-box { background: #0f0f1a; border: 1px solid #3a3a5a; border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
    .share-box input { flex: 1; background: transparent; border: none; color: #ccc; font-size: 0.9rem; outline: none; }
    #status-bar { padding: 8px 14px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
    .time-display { font-family: monospace; font-size: 1.1rem; color: #aaa; min-width: 110px; }
    #pending-count { background: #e74c3c; color: #fff; border-radius: 10px; font-size: 0.72rem; padding: 1px 7px; margin-left: 4px; display: none; }
</style>
@endpush
@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2>🎬 {{ $room->name }} <span class="badge badge-warning" id="room-status-badge">{{ ucfirst($room->status) }}</span></h2>
        <p class="text-muted">You are the host — you control playback for all participants.</p>
    </div>
</div>

<div class="share-box">
    <span style="color:#888;white-space:nowrap">🔗 Share link:</span>
    <input type="text" id="share-url" value="{{ $room->getShareUrl() }}" readonly>
    <button class="btn btn-secondary" onclick="copyShareUrl()" style="padding:6px 14px;font-size:0.85rem">Copy</button>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <div>
        <div class="video-wrap mb-2">
            <video id="host-video" controls>
                <source src="{{ $room->video_url }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>

        <div class="controls">
            <button class="btn btn-success" onclick="sendPlayback('play')" id="btn-play">▶ Play</button>
            <button class="btn btn-secondary" onclick="sendPlayback('pause')" id="btn-pause">⏸ Pause</button>
            <button class="btn btn-secondary" onclick="sendPlayback('stop')" id="btn-stop">⏹ Stop</button>
            <span class="time-display" id="time-display">0:00 / 0:00</span>
            <div style="margin-left:auto;">
                <span id="status-bar" style="background:#1e3a1a;color:#2ecc71;">● Live</span>
            </div>
        </div>

        <div class="mt-2">
            <button class="btn btn-danger" onclick="endRoom()" style="width:100%">⚠ End Session & Close Room</button>
        </div>
    </div>

    <div>
        <div class="card">
            <h3 style="margin-bottom:16px">Participants <span id="pending-count">0</span></h3>
            <div id="participants-list">
                @foreach($room->participants as $p)
                <div class="participant-item" id="participant-{{ $p->id }}">
                    <div>
                        <strong>{{ $p->name }}</strong>
                        <br><span class="badge badge-{{ $p->status === 'approved' ? 'success' : ($p->status === 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($p->status) }}</span>
                    </div>
                    @if($p->status === 'pending')
                    <div style="display:flex;gap:6px">
                        <button class="btn btn-success" onclick="approveParticipant({{ $p->id }})" style="padding:5px 10px;font-size:0.8rem">✓</button>
                        <button class="btn btn-danger" onclick="rejectParticipant({{ $p->id }})" style="padding:5px 10px;font-size:0.8rem">✗</button>
                    </div>
                    @endif
                </div>
                @endforeach
                @if($room->participants->isEmpty())
                <p class="text-muted text-center" id="no-participants-msg">No participants yet. Share the room link!</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const roomSlug = "{{ $room->slug }}";
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const video = document.getElementById('host-video');
let isSyncing = false;
let pendingCount = 0;

// Update time display
video.addEventListener('timeupdate', () => {
    const cur = formatTime(video.currentTime);
    const dur = isNaN(video.duration) ? '0:00' : formatTime(video.duration);
    document.getElementById('time-display').textContent = cur + ' / ' + dur;
});

function formatTime(s) {
    const m = Math.floor(s / 60), sec = Math.floor(s % 60);
    return m + ':' + (sec < 10 ? '0' : '') + sec;
}

function sendPlayback(action) {
    const currentTime = video.currentTime;
    if (action === 'play') video.play();
    else if (action === 'pause') video.pause();
    else if (action === 'stop') { video.pause(); video.currentTime = 0; }

    fetch(`/rooms/${roomSlug}/playback`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ action, current_time: action === 'stop' ? 0 : currentTime })
    });
}

// Detect manual seek
let lastSentTime = 0;
video.addEventListener('seeked', () => {
    if (!isSyncing && Math.abs(video.currentTime - lastSentTime) > 1) {
        lastSentTime = video.currentTime;
        fetch(`/rooms/${roomSlug}/playback`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ action: 'seek', current_time: video.currentTime })
        });
    }
});

function endRoom() {
    if (!confirm('End the session? All participants will be disconnected.')) return;
    fetch(`/rooms/${roomSlug}/end`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
    }).then(() => {
        document.getElementById('room-status-badge').textContent = 'Ended';
        document.getElementById('room-status-badge').className = 'badge badge-danger';
        alert('Session ended.');
    });
}

function approveParticipant(id) {
    fetch(`/rooms/${roomSlug}/participants/${id}/approve`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
    }).then(r => r.json()).then(data => {
        updateParticipantBadge(id, 'approved');
        decrementPending();
    });
}

function rejectParticipant(id) {
    fetch(`/rooms/${roomSlug}/participants/${id}/reject`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
    }).then(r => r.json()).then(() => {
        updateParticipantBadge(id, 'rejected');
        decrementPending();
    });
}

function updateParticipantBadge(id, status) {
    const el = document.getElementById('participant-' + id);
    if (!el) return;
    const badge = el.querySelector('.badge');
    badge.className = 'badge badge-' + (status === 'approved' ? 'success' : 'danger');
    badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
    const btns = el.querySelectorAll('button');
    btns.forEach(b => b.remove());
}

function decrementPending() {
    pendingCount = Math.max(0, pendingCount - 1);
    const el = document.getElementById('pending-count');
    el.textContent = pendingCount;
    el.style.display = pendingCount > 0 ? 'inline' : 'none';
}

function copyShareUrl() {
    const inp = document.getElementById('share-url');
    inp.select();
    document.execCommand('copy');
    alert('Link copied!');
}

// WebSocket via Laravel Echo + Reverb
function initEcho() {
    if (typeof window.Echo === 'undefined') { setTimeout(initEcho, 500); return; }

    // Listen for join requests on the host channel
    window.Echo.channel(`room.${roomSlug}.host`)
        .listen('.participant.join_request', (e) => {
            addParticipantToList(e);
            pendingCount++;
            const el = document.getElementById('pending-count');
            el.textContent = pendingCount;
            el.style.display = 'inline';
            document.getElementById('no-participants-msg') && (document.getElementById('no-participants-msg').style.display = 'none');
        });
}

function addParticipantToList(e) {
    const list = document.getElementById('participants-list');
    const noMsg = document.getElementById('no-participants-msg');
    if (noMsg) noMsg.style.display = 'none';

    if (document.getElementById('participant-' + e.participant_id)) return;

    const div = document.createElement('div');
    div.className = 'participant-item';
    div.id = 'participant-' + e.participant_id;
    div.innerHTML = `
        <div>
            <strong>${e.name}</strong>
            <br><span class="badge badge-warning">Pending</span>
        </div>
        <div style="display:flex;gap:6px">
            <button class="btn btn-success" onclick="approveParticipant(${e.participant_id})" style="padding:5px 10px;font-size:0.8rem">✓</button>
            <button class="btn btn-danger" onclick="rejectParticipant(${e.participant_id})" style="padding:5px 10px;font-size:0.8rem">✗</button>
        </div>`;
    list.appendChild(div);
}

initEcho();
</script>
@endpush
