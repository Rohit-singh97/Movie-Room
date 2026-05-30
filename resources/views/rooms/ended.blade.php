@extends('layouts.app')
@section('title', 'Room Ended')
@section('content')
<div style="max-width: 480px; margin: 80px auto 0;">
    <div class="card text-center" style="padding: 48px 40px;">
        <div style="font-size: 3rem; margin-bottom: 16px;">🎬</div>
        <h2 style="margin-bottom: 10px;">Session Ended</h2>
        <p class="text-muted mb-3">
            The movie room <strong style="color:#e0e0e0">{{ $room->name }}</strong> has been closed by the host.
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary" style="width:100%">← Back to Home</a>
    </div>
</div>
@endsection
