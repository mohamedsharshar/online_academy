<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    /** @use HasFactory<\Database\Factories\QuizFactory> */
    use HasFactory;

    protected $fillable = ['course_id', 'lesson_id', 'title', 'description', 'duration', 'passing_score', 'quiz_status', 'maximum_attempts', 'random_questions', 'random_options', 'show_correct_answers', 'show_score', 'available_from', 'available_until'];
    protected $casts = ['available_from' => 'datetime', 'available_until' => 'datetime'];
    public function course() { return $this->belongsTo(Course::class); }
    public function lesson() { return $this->belongsTo(Lesson::class); }
    public function questions() { return $this->belongsToMany(Question::class, 'quiz_question')->withPivot(['marks', 'sort_order']); }
    public function attempts() { return $this->hasMany(QuizAttempt::class); }
    public function retakeRequests() { return $this->hasMany(QuizRetakeRequest::class); }
    
}
