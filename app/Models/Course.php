<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = ['teacher_id', 'category_id', 'grade_id', 'subject_id', 'title', 'slug', 'short_description', 'description', 'thumbnail', 'cover', 'price', 'discount', 'is_free', 'status', 'published_at'];
    protected $casts = ['published_at' => 'datetime', 'is_free' => 'boolean'];
    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function sections() { return $this->hasMany(CourseSection::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function quizzes() { return $this->hasMany(Quiz::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    
}
