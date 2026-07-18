<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    /** @use HasFactory<\Database\Factories\LessonProgressFactory> */
    use HasFactory;

    protected $fillable = ['student_id', 'lesson_id', 'completed', 'watch_time', 'last_position'];
    public function student() { return $this->belongsTo(Student::class); }
    public function lesson() { return $this->belongsTo(Lesson::class); }
    
}
