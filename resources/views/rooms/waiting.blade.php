@extends('layouts.app')
@section('title', 'Waiting for Approval')
@push('styles')
<style>
    .spinner { width: 48px; height: 48px; border: 5px solid #2a2a4a; border-top: 5px solid #7c6af7; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px; }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush
@section('content')
<div style="max-width: 480px; margin: 80px auto 0;">
    <div class="card text-center" style="padding: 48px 40px;">
        <div class="spinner"></div>
        <h2 style="margin-bottom: 10px;">Waiting for Approval</h2>
        <p class="text-muted mb-3">
            Hi <strong style="color:#e0e0e0">{{ $participant->name }}</strong>! 
            The host has been notified of your request. Please wait...
        </p>
        <div class="alert alert-info">
            Once approved, you'll automatically be redirected to the room.
        </div>
        <p class="text-muted" style="font-size:0.82rem; margin-top:14px;">Room: <strong style="color:#ccc">{{ $room->name }}</strong></p>
    </div>
</div>
@endsection
@push('scripts')
<script>
const roomSlug = "{{ $room->slug }}";
const participantId = {{ $participant->id }};

function initEcho() {
    if (typeof window.Echo === 'undefined') { setTimeout(initEcho, 500); return; }

    window.Echo.channel(`room.${roomSlug}`)
        .listen('.participant.status_updated', (e) => {
            if (e.participant_id == participantId) {
                if (e.status === 'approved') {
                    window.location.href = `/rooms/${roomSlug}/watch/${participantId}`;
                } else if (e.status === 'rejected') {
                    alert('Your join request was declined by the host.');
                    window.location.href = `/rooms/${roomSlug}`;
                }
            }
        })
        .listen('.room.ended', (e) => {
            alert('The host has ended this room.');
            window.location.href = '/';
        });
}

initEcho();
</script>
@endpush
