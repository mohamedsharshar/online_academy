<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Course extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    protected $fillable = ['uuid', 'teacher_id', 'grade_id', 'subject_id', 'category_id', 'title', 'slug', 'short_description', 'full_description', 'price', 'discount', 'is_free', 'status', 'thumbnail', 'cover', 'published_at', 'is_featured', 'seo_title', 'seo_description'];

    protected $casts = [
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'published_at' => 'datetime',
    ];

    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function sections() { return $this->hasMany(CourseSection::class); }
    public function lessons() { return $this->hasManyThrough(Lesson::class, CourseSection::class, 'course_id', 'section_id'); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
}