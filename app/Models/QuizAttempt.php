<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    /** @use HasFactory<\Database\Factories\QuizAttemptFactory> */
    use HasFactory;

    protected $fillable = ['student_id', 'quiz_id', 'score', 'percentage', 'duration', 'attempt_number', 'status', 'started_at', 'finished_at', 'warnings'];
    protected $casts = ['started_at' => 'datetime', 'finished_at' => 'datetime'];
    public function student() { return $this->belongsTo(Student::class); }
    public function quiz() { return $this->belongsTo(Quiz::class); }
    
}
