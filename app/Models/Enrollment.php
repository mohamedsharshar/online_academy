<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;

    protected $fillable = ['student_id', 'course_id', 'order_id', 'status', 'progress', 'started_at', 'total_learning_time', 'completed_at', 'current_lesson_id'];
    protected $casts = ['completed_at' => 'datetime'];
    public function student() { return $this->belongsTo(Student::class); }
    public function course() { return $this->belongsTo(Course::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function currentLesson() { return $this->belongsTo(Lesson::class, 'current_lesson_id'); }
}
