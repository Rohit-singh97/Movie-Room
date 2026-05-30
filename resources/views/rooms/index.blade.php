@extends('layouts.app')
@section('title', 'Movie Room - Watch Together')
@section('content')
<div class="text-center" style="padding: 80px 0 40px;">
    <div style="font-size: 4rem; margin-bottom: 16px;">🎬</div>
    <h1 style="font-size: 2.6rem; color: #7c6af7; margin-bottom: 12px;">Movie Room</h1>
    <p style="font-size: 1.2rem; color: #aaa; max-width: 500px; margin: 0 auto 40px;">
        Create a virtual movie room and watch videos in perfect sync with friends — no matter where they are.
    </p>
    <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('rooms.create') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 14px 32px;">
            ✨ Create a Room
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; margin-top: 40px;">
    <div class="card text-center">
        <div style="font-size:2rem;margin-bottom:10px;">🔗</div>
        <h3 style="margin-bottom:8px;">Share a Link</h3>
        <p class="text-muted">Create a room and share the unique link with anyone you want to watch with.</p>
    </div>
    <div class="card text-center">
        <div style="font-size:2rem;margin-bottom:10px;">🎮</div>
        <h3 style="margin-bottom:8px;">Host Controls</h3>
        <p class="text-muted">As the host, you control play, pause, and stop — everyone stays perfectly in sync.</p>
    </div>
    <div class="card text-center">
        <div style="font-size:2rem;margin-bottom:10px;">⚡</div>
        <h3 style="margin-bottom:8px;">Real-Time Sync</h3>
        <p class="text-muted">Powered by WebSockets — playback updates are instant for all participants.</p>
    </div>
</div>
@endsection
