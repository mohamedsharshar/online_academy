<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'lesson_id', 'title', 'description', 'type', 'sort_order',
        'is_downloadable', 'visibility', 'original_name', 'generated_name',
        'extension', 'mime_type', 'disk', 'file_path', 'checksum', 'file_size',
        'uploaded_by'
    ];

    protected $casts = [
        'is_downloadable' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}