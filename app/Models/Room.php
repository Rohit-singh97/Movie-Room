<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'video_url',
        'host_id',
        'status',
        'is_playing',
        'current_time',
        'playback_updated_at',
    ];

    protected $casts = [
        'is_playing' => 'boolean',
        'current_time' => 'float',
        'playback_updated_at' => 'datetime',
    ];

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(RoomParticipant::class);
    }

    public function approvedParticipants(): HasMany
    {
        return $this->hasMany(RoomParticipant::class)->where('status', 'approved');
    }

    public function pendingParticipants(): HasMany
    {
        return $this->hasMany(RoomParticipant::class)->where('status', 'pending');
    }

    public function isEnded(): bool
    {
        return $this->status === 'ended';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getShareUrl(): string
    {
        return route('rooms.show', $this->slug);
    }
}
