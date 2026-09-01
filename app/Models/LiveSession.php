<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LiveSession extends Model
{
    use HasFactory, HasUuids;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    protected $fillable = [
        'uuid',
        'teacher_id',
        'course_id',
        'subject_id',
        'title',
        'description',
        'thumbnail',
        'status',
        'starts_at',
        'ended_at',
        'meeting_provider',
        'meeting_url',
        'recorded_url',
        'viewers_count',
        'provider_room_id',
        'recording_status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    // Boot method removed because HasUuids handles it

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function recordings()
    {
        return $this->hasMany(LiveSessionRecording::class);
    }

    public function getDynamicStatusAttribute()
    {
        if ($this->status === 'recorded') {
            return 'recorded';
        }

        // If it's older than 3 hours, consider it recorded/finished automatically
        if ($this->starts_at && $this->starts_at->copy()->addHours(3)->isPast()) {
            return 'recorded';
        }

        // If it's upcoming but past its start time by up to 3 hours, the teacher might be late or live
        // But if the teacher hasn't started it yet (status still upcoming), we still show it as upcoming or live?
        // Let's just keep it as is if it's within the 3 hour window.
        return $this->status;
    }
}
