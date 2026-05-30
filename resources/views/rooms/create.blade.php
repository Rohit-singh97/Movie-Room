@extends('layouts.app')
@section('title', 'Create a Room')
@section('content')
<div style="max-width: 540px; margin: 0 auto;">
    <div class="mb-3">
        <a href="{{ route('home') }}" class="text-muted" style="text-decoration:none;">← Back to Home</a>
    </div>
    <div class="card">
        <h2 style="margin-bottom: 6px;">Create a Movie Room</h2>
        <p class="text-muted mb-3">Set up your virtual screening room. You'll get a shareable link to invite participants.</p>

        <form method="POST" action="{{ route('rooms.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Room Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name') }}" placeholder="e.g. Friday Night Cinema" required maxlength="100">
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="video_url">Video URL</label>
                <input type="url" id="video_url" name="video_url" class="form-control" 
                       value="{{ old('video_url') }}" 
                       placeholder="https://example.com/path/to/video.mp4" required maxlength="2048">
                <small class="text-muted mt-1" style="display:block">Enter a publicly accessible .mp4 or video URL.</small>
                @error('video_url')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; font-size:1rem; padding:12px;">
                🎬 Create Room &amp; Get Shareable Link
            </button>
        </form>
    </div>
</div>
@endsection
