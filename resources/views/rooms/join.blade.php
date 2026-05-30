@extends('layouts.app')
@section('title', 'Join: ' . $room->name)
@section('content')
<div style="max-width: 480px; margin: 60px auto 0;">
    <div class="card text-center" style="padding: 40px;">
        <div style="font-size: 3rem; margin-bottom: 16px;">🎬</div>
        <h2 style="margin-bottom: 8px;">{{ $room->name }}</h2>
        <p class="text-muted mb-3">You've been invited to a movie room. Enter your name to request access.</p>

        <form method="POST" action="{{ route('rooms.join', $room->slug) }}">
            @csrf
            <div class="form-group" style="text-align:left;">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       placeholder="Enter your display name" required maxlength="50" autofocus>
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; font-size:1rem; padding:12px;">
                Request to Join
            </button>
        </form>
    </div>
</div>
@endsection
