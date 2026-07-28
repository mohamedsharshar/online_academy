<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    /** @use HasFactory<\Database\Factories\AssignmentFactory> */
    use HasFactory;

    protected $fillable = ['course_id', 'lesson_id', 'teacher_id', 'title', 'description', 'instructions', 'status', 'due_date', 'available_from', 'max_grade', 'passing_grade', 'allow_late_submission', 'allow_resubmission', 'maximum_attempts', 'visibility'];
    protected $casts = ['due_date' => 'datetime', 'available_from' => 'datetime'];
    public function course() { return $this->belongsTo(Course::class); }
    public function lesson() { return $this->belongsTo(Lesson::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }
    
}
