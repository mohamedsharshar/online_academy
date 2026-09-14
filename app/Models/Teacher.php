<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'bio', 'experience', 'specialization', 'nationality', 'rating', 'students_count', 'courses_count', 'social_links', 'status'];
    protected $casts = ['social_links' => 'array'];
    public function user() { return $this->belongsTo(User::class); }
    public function courses() { return $this->hasMany(Course::class, 'teacher_id', 'user_id'); }
    
}
