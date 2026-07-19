<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id', 'course_id', 'title', 'provider', 'video_url', 'video_key',
        'duration', 'resolution', 'file_size', 'thumbnail', 'language',
        'visibility', 'status', 'type', 'watermark', 'allow_download', 'require_watermark'
    ];

    protected $casts = [
        'watermark' => 'boolean',
        'allow_download' => 'boolean',
        'require_watermark' => 'boolean',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function subtitles()
    {
        return $this->hasMany(Subtitle::class);
    }
}