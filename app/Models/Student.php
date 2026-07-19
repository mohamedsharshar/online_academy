<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'grade_id', 'stream', 'school', 'parent_name', 'parent_phone', 'points', 'level'];
    public function user() { return $this->belongsTo(User::class); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function lessonProgress() { return $this->hasMany(LessonProgress::class); }
    public function quizAttempts() { return $this->hasMany(QuizAttempt::class); }
    public function assignmentSubmissions() { return $this->hasMany(AssignmentSubmission::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function favorites() { return $this->hasMany(Favorite::class); }
    
}
