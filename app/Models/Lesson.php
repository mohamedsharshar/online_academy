<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'section_id', 'title', 'slug', 'lesson_type', 
        'duration', 'preview', 'sort_order', 'description', 
        'short_description', 'status', 'published_at', 
        'scheduled_publish', 'seo_title', 'seo_description'
    ];

    protected $casts = [
        'preview' => 'boolean',
        'published_at' => 'datetime',
        'scheduled_publish' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function section()
    {
        return $this->belongsTo(CourseSection::class);
    }

    public function video()
    {
        return $this->hasOne(Video::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}