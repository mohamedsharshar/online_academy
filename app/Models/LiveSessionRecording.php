<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LiveSessionRecording extends Model
{
    use HasFactory, HasUuids;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    protected $fillable = [
        'uuid',
        'live_session_id',
        'provider_recording_id',
        'playback_url',
        'duration',
        'file_size',
        'status',
    ];

    public function liveSession()
    {
        return $this->belongsTo(LiveSession::class);
    }
}
