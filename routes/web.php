<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ParticipantController;

Route::get('/', [RoomController::class, 'index'])->name('home');
// Show all rooms
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

// Room creation (host)
Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');

// Room management (host)
Route::get('/rooms/{slug}/host', [RoomController::class, 'hostView'])->name('rooms.host');
Route::post('/rooms/{slug}/playback', [RoomController::class, 'updatePlayback'])->name('rooms.playback');
Route::post('/rooms/{slug}/end', [RoomController::class, 'endRoom'])->name('rooms.end');
Route::post('/rooms/{slug}/participants/{participant}/approve', [ParticipantController::class, 'approve'])->name('participants.approve');
Route::post('/rooms/{slug}/participants/{participant}/reject', [ParticipantController::class, 'reject'])->name('participants.reject');

// Room join (participant)
Route::get('/rooms/{slug}', [RoomController::class, 'show'])->name('rooms.show');
Route::post('/rooms/{slug}/join', [ParticipantController::class, 'join'])->name('rooms.join');

// Participant watch view
Route::get('/rooms/{slug}/watch/{participantId}', [RoomController::class, 'watchView'])->name('rooms.watch');
