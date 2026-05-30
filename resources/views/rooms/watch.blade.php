@extends('layouts.app')
@section('title', 'Watching: ' . $room->name)
@push('styles')
<style>
    .video-wrap { position: relative; background: #000; border-radius: 10px; overflow: hidden; aspect-ratio: 16/9; }
    .video-wrap video { width: 100%; height: 100%; display: block; pointer-events: none; }
    .sync-badge { position: absolute; top: 12px; right: 14px; background: rgba(0,0,0,0.7); color: #2ecc71; font-size: 0.8rem; padding: 4px 12px; border-radius: 20px; font-weight: 600; }
    .info-bar { background: #1a1a2e; border: 1px solid #2a2a4a; border-radius: 10px; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; margin-top: 14px; flex-wrap: wrap; gap: 10px; }
    .participant-notice { background: #1a2a3a; border: 1px solid #3498db; border-radius: 8px; padding: 12px 18px; margin-top: 14px; font-size: 0.9rem; color: #5dade2; }
    #overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 10px; }
    #overlay .overlay-icon { font-size: 4rem; }
    #overlay .overlay-text { color: #ccc; font-size: 1.1rem; }
</style>
@endpush
@section('content')
<div class="d-flex justify-between align-items-center mb-3">
    <div>
        <h2>🎬 {{ $room->name }}</h2>
        <p class="text-muted">Watching as <strong style="color:#e0e0e0">{{ $participant->name }}</strong></p>
    </div>
    <span class="badge badge-success" id="sync-status">⚡ Synced</span>
</div>

<div class="video-wrap">
    <video id="watch-video" preload="metadata">
        <source src="{{ $room->video_url }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="sync-badge" id="sync-badge">⚡ Live Sync</div>
    <div id="overlay">
        <div class="overlay-icon">⏳</div>
        <div class="overlay-text">Waiting for host to start playback...</div>
    </div>
</div>

<div class="info-bar">
    <div style="display:flex;align-items:center;gap:12px">
        <span id="playback-status" style="font-weight:600;color:#888">Waiting</span>
        <span style="font-family:monospace;color:#aaa" id="time-display">0:00</span>
    </div>
    <div class="text-muted" style="font-size:0.85rem">Host controls playback — sit back and enjoy!</div>
</div>

<div class="participant-notice">
    🎮 <strong>Host-controlled room</strong> — All playback is synchronized with the host in real time.
    You cannot control the video directly.
</div>
@endsection
@push('scripts')
<script>
const roomSlug = "{{ $room->slug }}";
const participantId = {{ $participant->id }};
const video = document.getElementById('watch-video');
const overlay = document.getElementById('overlay');
let started = false;

// If room is already playing when participant joins
@if($room->is_playing)
video.addEventListener('canplay', function onCanPlay() {
    video.removeEventListener('canplay', onCanPlay);

    const serverTime = {{ $room->current_time }};
    const elapsed = (
        Date.now() -
        new Date("{{ $room->playback_updated_at?->toISOString() ?? now()->toISOString() }}").getTime()
    ) / 1000;

    video.currentTime = serverTime + elapsed;

    video.play().catch(err => {
        console.log('Autoplay blocked:', err);
    });

    overlay.style.display = 'none';
    started = true;
    updateStatus('playing');
}, { once: true });
@endif

function formatTime(seconds) {
    const m = Math.floor(seconds / 60);
    const s = Math.floor(seconds % 60);

    return m + ':' + (s < 10 ? '0' : '') + s;
}

video.addEventListener('timeupdate', () => {
    document.getElementById('time-display').textContent =
        formatTime(video.currentTime);
});

function updateStatus(status) {
    const el = document.getElementById('playback-status');

    switch (status) {
        case 'playing':
            el.textContent = '▶ Playing';
            el.style.color = '#2ecc71';
            break;

        case 'paused':
            el.textContent = '⏸ Paused';
            el.style.color = '#f1c40f';
            break;

        case 'stopped':
            el.textContent = '⏹ Stopped';
            el.style.color = '#888';
            break;

        default:
            el.textContent = 'Waiting';
            el.style.color = '#888';
    }
}

function syncVideo(event) {

    console.log('Playback Event Received:', event);

    const action = event.action;
    const time = parseFloat(event.current_time || 0);

    let latency = 0;

    if (event.server_time) {
        latency =
            (Date.now() - new Date(event.server_time).getTime()) / 1000;
    }

    switch (action) {

        case 'play':

            video.currentTime = time + latency;

            video.play().catch(err => {
                console.log('Play failed:', err);
            });

            overlay.style.display = 'none';
            started = true;

            updateStatus('playing');
            break;

        case 'pause':

            video.pause();
            video.currentTime = time;

            updateStatus('paused');
            break;

        case 'seek':

            video.currentTime = time + latency;
            break;

        case 'stop':

            video.pause();
            video.currentTime = 0;

            overlay.style.display = 'flex';

            updateStatus('stopped');
            break;
    }
}

function initEcho() {

    if (typeof window.Echo === 'undefined') {

        console.log('Waiting for Echo to load...');

        setTimeout(initEcho, 500);

        return;
    }

    console.log('Echo Loaded Successfully');

    const channel = window.Echo.channel(`room.${roomSlug}`);

    channel
        .subscribed(() => {
            console.log('SUBSCRIBED TO:', roomSlug);
        })
        .error((error) => {
            console.error('CHANNEL ERROR:', error);
        })
        .listen('.playback.updated', (event) => {

            console.log('🔥 PLAYBACK UPDATED:', event);

            syncVideo(event);
        })
        .listen('.room.ended', (event) => {

            console.log('ROOM ENDED EVENT:', event);

            video.pause();

            alert('The host has ended the session. Thank you for watching!');

            window.location.href = "/";
        });
}

// Start Echo connection
initEcho();
</script>
@endpush
